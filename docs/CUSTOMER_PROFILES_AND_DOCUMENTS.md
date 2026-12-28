# Customer profiles and insurance documents

## Features
- Optional customer profile photo, stored on the private local disk.
- Customer profile page with contact details and linked insurance policies.
- Customer-level and policy-linked document uploads.
- Document categories: KYC, policy schedule, premium receipt, proposal, renewal, claim and other.
- Authenticated download and delete actions; every action checks agency ownership and document/customer relationship.
- Upload allowlist: PDF, JPG, JPEG, PNG, WEBP, DOC and DOCX. Profile photos are images only. Maximum document size is 10 MB and profile photo size is 2 MB.
- Files are stored outside the public web root using Laravel's private local disk.

## Setup
Run the migration after pulling the feature branch:

```bash
php artisan migrate
```

No public storage symlink is needed. Do not move private customer documents into `public/storage`.

## Privacy
Customer identity documents and insurance files contain sensitive personal information. Only authenticated users in the owning agency can view or download them. Do not upload real customer files into a demo or test environment. Configure regular encrypted backups and retention/deletion policies before production use.
