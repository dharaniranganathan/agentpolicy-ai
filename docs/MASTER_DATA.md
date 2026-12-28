# AgentPolicy AI — Master Data Centre

The Master Data Centre provides agency-scoped insurer and product catalogues, CSV import/export, and an audit-friendly import history.

## What updates immediately
- Insurers and products are stored in the agency catalogue and are available to policy/product forms on the next request.
- Existing matching rows are updated by insurer name, or by insurer + product name.
- Product imports only attach to an insurer already present in the same agency. Unknown insurer references are skipped and counted.
- Commission rules remain managed in the existing Commission Management page and are linked to the agency's insurer/product records.

## CSV formats

Insurers: `name,phone,email,website`

Products: `insurer_name,name,category,description`

The export buttons produce the same formats and can be used as templates. CSV upload is limited to 5 MB. Import runs record source label, user, status and row counts.

## Official / external sources

Use current IRDAI publications and insurer-issued catalogues as source files. This release supports importing those files; it does **not** claim a live IRDAI API exists or scrape insurer websites. No official public real-time API was verified for this implementation. An API connector should only be enabled after the source owner, endpoint, authentication, permitted use and update frequency are confirmed.

## Data boundaries

All queries and writes are scoped to the signed-in user's agency. Import updates catalogue fields only; it does not change existing policies, customer records, collected premiums, commission transactions or accounting entries.
