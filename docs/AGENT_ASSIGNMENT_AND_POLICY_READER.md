# Agent assignment and AI policy document reader

## Agent-wise assignment

- Owners and admins can assign each customer to an active agent in the same agency.
- New customers created by an agent are automatically assigned to that agent.
- Agents can list, open, edit and manage only customers assigned to their account.
- Policies inherit the assigned agent from their customer. Agents can only create policies for customers assigned to them and only see their assigned policies.
- Related follow-ups, premium due items, collection receipts and commission entries are filtered to the agent's assigned policies/customers. Policy AI summaries also enforce the assignment boundary.
- Customer documents and profile photos follow the same customer access boundary.
- Owners, admins, accountants and viewers retain their role-based agency-wide access according to the RBAC rules.
- Existing records remain unassigned after migration. An owner or admin should assign them from the customer edit screen before agents can access them.

## AI policy document reader

The customer profile page offers **AI extract** for policy, renewal and proposal documents:
- JPG, PNG and WEBP images are sent to the configured vision model.
- Text-based PDFs are read using the Poppler `pdftotext` command and the extracted text is sent to the configured AI model.
- Scanned PDFs without selectable text are not OCR'd in this MVP. Upload a clear page image instead.
- DOC/DOCX files can still be stored and downloaded but are not supported by AI extraction.
- The user must check the consent box every time. The full document image or extracted PDF text may contain personal and policy information and is sent to the configured AI provider.
- The AI returns suggested field values only. It does not create or update a policy. The agent must compare every value with the source document and enter approved values manually.
- The reader does not interpret coverage, exclusions, claim eligibility, legal terms or provide insurance recommendations.

## Configuration

Keep the existing AI settings private in `.env`:

```dotenv
AGENTPOLICY_AI_ENABLED=true
AGENTPOLICY_AI_API_KEY=your-private-provider-key
AGENTPOLICY_AI_BASE_URL=https://api.groq.com/openai/v1
AGENTPOLICY_AI_MODEL=openai/gpt-oss-20b
AGENTPOLICY_DOCUMENT_AI_MODEL=qwen/qwen3.8-27b
```

The document model must support image inputs for image extraction. Change it to a vision-capable model available to your provider account. Never commit API keys or send them in chat.

For text-based PDF extraction, install Poppler so `pdftotext` is available on the application server. On Windows, install Poppler for Windows and add its `Library/bin` directory to the system PATH, then restart the terminal/web server.

After editing `.env`, run:

```bash
php artisan config:clear
php artisan migrate
```

Uploaded documents remain encrypted at rest using the application's Laravel encryption key. Keep `APP_KEY` backed up securely; losing it makes stored documents unreadable.
