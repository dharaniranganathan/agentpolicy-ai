# AI Voice-to-CRM

## First release

AgentPolicy AI includes a browser-based voice note capture workflow for Tamil and English.

1. Open **AI Voice-to-CRM** from the application navigation.
2. Select an agency customer.
3. Choose Tamil or English speech recognition.
4. Record a note, or type/paste it manually when browser speech recognition is unavailable.
5. Review and edit the transcript, summary and optional follow-up.
6. Confirm to create a customer activity and, when supplied, a follow-up task.

## Privacy and safety

- Speech recognition is provided by the browser's Web Speech API where supported. Browser vendors may process speech according to their own privacy terms.
- AgentPolicy AI does not upload or persist microphone audio in this feature. Only the text the agent confirms is saved.
- The server validates that the selected customer belongs to the signed-in user's agency. Agents may only use customers assigned to them.
- Saving an activity and its optional follow-up is a single database transaction.
- No policy, premium, payment, commission or customer master data is changed automatically.
- The agent must review the transcript and explicitly submit the form.

## Browser support

Speech recognition support varies by browser and device. Use a secure HTTPS origin and grant microphone permission. If speech recognition is unavailable, the transcript field remains fully usable for manual notes.

## Scope boundary

This release is voice transcription plus confirmed CRM activity/follow-up creation. It does not claim to provide generative AI extraction, automatic customer matching, or guaranteed support across every browser. Those can be added later behind a separately configured AI provider and explicit review step.
