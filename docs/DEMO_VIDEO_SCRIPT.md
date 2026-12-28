# AgentPolicy AI product demo recording script

**Target length:** 4–5 minutes  
**Format:** 1080p landscape screen recording with captions; record the responsive mobile layout as a short second pass.  
**Demo data:** Use synthetic names, phone numbers, policy references and insurer data only. Never record real customer data.

## Scene 1 — Product introduction (0:00–0:20)
Show the AgentPolicy AI login and dashboard.
Narration: “AgentPolicy AI brings customer management, policy renewals, premium collections and agency finances into one workspace for insurance agents and small agencies.”

## Scene 2 — Customer and policy CRM (0:20–1:05)
Open Customers, show a synthetic customer record, then open Policies and show insurer, product, premium, renewal date and policy status.
Narration: “Agents can keep customer and policy information organized, then quickly see upcoming renewals and follow-up work.”

## Scene 3 — Premium collections and receipts (1:05–1:55)
Open Premium Collections. Show a premium due item, record a partial UPI collection, then record the remaining amount. Expand receipt history to show both receipts.
Narration: “A policy premium can be collected in instalments. Each collection has its own receipt, method, date and reference, while the outstanding balance updates automatically.”

## Scene 4 — Commission management (1:55–2:55)
Open Commissions. Add a synthetic product-specific commission rule, generate entries from active policies, and record a partial insurer commission receipt.
Narration: “Commission rules can be configured by product or insurer. The system calculates expected commission and tracks received and pending amounts.”

## Scene 5 — Agency accounting (2:55–3:35)
Open Accounting. Record synthetic business income and an operating expense. Show total income, expenses and net cashbook.
Narration: “The agency cashbook tracks business income and expenses separately from customer premium collections.”

## Scene 6 — Follow-ups, renewals and language (3:35–4:10)
Show follow-up tasks, renewal list and switch English/Tamil if all visible strings have been translated in the build being recorded.
Narration: “The dashboard helps agents stay ahead of renewals and customer follow-ups. The interface supports English and Tamil.”

## Scene 7 — Close (4:10–4:30)
Return to dashboard and show the product name.
Narration: “AgentPolicy AI — one workspace for your insurance business.”

## Recording checklist
- Run the exact commit that passed CI, not an unverified local edit.
- Use synthetic demo records only.
- Verify all visible actions before recording.
- Do not show API keys, environment variables, email addresses, customer phone numbers or personal documents.
- Add captions and a brief disclaimer: “Illustrative demo using sample data. Commission rates and insurer payments depend on actual agreements.”
- The recording is not a substitute for production security, privacy, legal, accounting or insurer integration review.

## Current demo limitation
This repository contains the recording plan, not a captured product video. A genuine screen-recorded demo requires the application to be running in a browser with seeded sample data. Record the browser session after the Codespaces end-to-end check; do not present a mockup or slide deck as a live software demo.
