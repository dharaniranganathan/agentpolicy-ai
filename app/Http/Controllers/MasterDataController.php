<?php

namespace App\Http\Controllers;

use App\Models\Insurer;
use App\Models\MasterDataSyncRun;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MasterDataController extends Controller
{
    public function index(Request $request)
    {
        $agencyId = $request->user()->agency_id;

        return view('master-data.index', [
            'insurerCount' => Insurer::where('agency_id', $agencyId)->count(),
            'productCount' => Product::where('agency_id', $agencyId)->count(),
            'recentRuns' => MasterDataSyncRun::where('agency_id', $agencyId)->with('user')->latest()->limit(10)->get(),
        ]);
    }

    public function import(Request $request)
    {
        $data = $request->validate([
            'data_type' => ['required', Rule::in(['insurers', 'products'])],
            'source_name' => ['required', 'string', 'max:150'],
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $agencyId = $request->user()->agency_id;
        $run = MasterDataSyncRun::create([
            'agency_id' => $agencyId,
            'user_id' => $request->user()->id,
            'data_type' => $data['data_type'],
            'source_name' => $data['source_name'],
            'status' => 'processing',
        ]);

        try {
            $handle = fopen($request->file('file')->getRealPath(), 'r');
            if ($handle === false) {
                throw new \RuntimeException('The uploaded CSV could not be opened.');
            }

            $headers = fgetcsv($handle);
            $headers = is_array($headers) ? array_map(fn ($value) => Str::snake(trim((string) $value)), $headers) : [];
            $required = $data['data_type'] === 'insurers'
                ? ['name']
                : ['insurer_name', 'name'];

            if (array_diff($required, $headers)) {
                fclose($handle);
                throw new \InvalidArgumentException('CSV headers are missing. Required: '.implode(', ', $required));
            }

            $counts = ['seen' => 0, 'created' => 0, 'updated' => 0, 'skipped' => 0];
            DB::transaction(function () use ($handle, $headers, $data, $agencyId, &$counts) {
                while (($values = fgetcsv($handle)) !== false) {
                    if (count(array_filter($values, fn ($value) => trim((string) $value) !== '')) === 0) {
                        continue;
                    }

                    $counts['seen']++;
                    $row = [];
                    foreach ($headers as $index => $header) {
                        $row[$header] = trim((string) ($values[$index] ?? ''));
                    }

                    if (empty($row['name'])) {
                        $counts['skipped']++;
                        continue;
                    }

                    if ($data['data_type'] === 'insurers') {
                        $record = Insurer::firstOrNew([
                            'agency_id' => $agencyId,
                            'name' => $row['name'],
                        ]);
                        $isNew = ! $record->exists;
                        $record->fill([
                            'phone' => $row['phone'] ?? null,
                            'email' => $row['email'] ?? null,
                            'website' => $row['website'] ?? null,
                        ]);
                    } else {
                        $insurer = Insurer::where('agency_id', $agencyId)
                            ->where('name', $row['insurer_name'] ?? '')
                            ->first();
                        if (! $insurer) {
                            $counts['skipped']++;
                            continue;
                        }

                        $record = Product::firstOrNew([
                            'agency_id' => $agencyId,
                            'insurer_id' => $insurer->id,
                            'name' => $row['name'],
                        ]);
                        $isNew = ! $record->exists;
                        $record->fill([
                            'category' => $row['category'] ?? null,
                            'description' => $row['description'] ?? null,
                        ]);
                    }

                    $record->save();
                    $counts[$isNew ? 'created' : 'updated']++;
                }
                fclose($handle);
            });

            $run->update([
                'status' => 'completed',
                'rows_seen' => $counts['seen'],
                'rows_created' => $counts['created'],
                'rows_updated' => $counts['updated'],
                'rows_skipped' => $counts['skipped'],
                'message' => 'Import completed. Existing matching records were updated; unmatched product insurer names were skipped.',
            ]);
        } catch (\Throwable $exception) {
            $run->update([
                'status' => 'failed',
                'message' => Str::limit($exception->getMessage(), 1000),
            ]);
            return back()->withErrors(['file' => 'Import failed: '.$exception->getMessage()]);
        }

        return redirect()->route('master-data.index')->with('success', 'Master data import completed.');
    }

    public function export(Request $request, string $type)
    {
        abort_unless(in_array($type, ['insurers', 'products'], true), 404);
        $agencyId = $request->user()->agency_id;
        $filename = $type.'-master-data.csv';

        return response()->streamDownload(function () use ($type, $agencyId) {
            $output = fopen('php://output', 'w');
            if ($type === 'insurers') {
                fputcsv($output, ['name', 'phone', 'email', 'website']);
                Insurer::where('agency_id', $agencyId)->orderBy('name')->chunk(200, function ($items) use ($output) {
                    foreach ($items as $item) fputcsv($output, [$item->name, $item->phone, $item->email, $item->website]);
                });
            } else {
                fputcsv($output, ['insurer_name', 'name', 'category', 'description']);
                Product::where('agency_id', $agencyId)->with('insurer')->orderBy('name')->chunk(200, function ($items) use ($output) {
                    foreach ($items as $item) fputcsv($output, [$item->insurer?->name, $item->name, $item->category, $item->description]);
                });
            }
            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
