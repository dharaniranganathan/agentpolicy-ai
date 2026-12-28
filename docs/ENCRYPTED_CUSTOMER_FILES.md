# Encrypted customer profiles and insurance documents

## Encryption at rest
- Customer profile photos and uploaded insurance/customer documents are encrypted before being written to Laravel's private local disk.
- Encryption uses Laravel authenticated encryption through Crypt::encryptString and the application's APP_KEY.
- Stored files use the .enc extension and contain encrypted payloads, not directly viewable originals.
- The app decrypts content only after authentication and agency/customer ownership checks, when an authorized avatar or download request is made.
- Decryption errors fail closed; encrypted bytes are never returned as a fallback.

## Key management and operations
- Keep APP_KEY secret and never commit it to Git or expose it in chat.
- Back up APP_KEY separately and securely alongside encrypted file backups. Losing or changing the key without a planned key-rotation process makes existing encrypted files unrecoverable.
- Do not use different APP_KEY values between app instances that need to read the same files.
- Use HTTPS in production, restrict server and backup access, enable access logging, malware scanning, and retention/deletion policies.
- Existing files uploaded before this encryption change are not automatically migrated. Before enabling this feature on an installation that already has uploaded files, migrate those files securely or re-upload them; do not mix plaintext and encrypted files.
- Encryption protects files at rest. An authorized user viewing or downloading a file receives its decrypted contents, as required for use.
