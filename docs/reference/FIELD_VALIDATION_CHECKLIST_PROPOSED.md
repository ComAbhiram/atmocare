# Field Validation Checklist — PROPOSED project-local replacement

> **Status: proposal awaiting owner approval.** The original "Field Validation Checklist" named in Document 01, Section 9 was not supplied and has **not** been recovered. This replacement is derived from Document 01 §9, Document 19 (Forms, Validation, SMTP) §3–§7 and §20, Document 04 §5 and Document 08 §4. It covers the fields that exist in the approved Atmocare HTML. If the original turns up, it replaces this file.

Rules for every field: trim surrounding whitespace; reject whitespace-only input; validate on the client for feedback and on the server for security; keep valid Unicode; never render input as HTML (escape on output); use WordPress/WooCommerce APIs, not raw SQL; show accessible field-level errors (`aria-describedby`, `aria-invalid`) and keep the user's input on error.

## Contact form (`contact.html`)

| Field | Required | Accept | Reject | Limits |
|---|---|---|---|---|
| Name | yes | Letters in any script, spaces, `.` `'` `-` (e.g. "Mary-Jane O'Neil", "محمد") | digits, `<>{}[];` and other symbols, URLs, only punctuation | 2–80 characters |
| Email | yes | RFC-valid address (`is_email()`), plus-addressing, subdomains, IDN | missing `@`/domain, spaces, consecutive dots, header-injection characters (CR/LF) | ≤ 254 |
| Phone | yes | digits, leading `+`, spaces (as the HTML pattern `[0-9+ ]{4,15}`) | letters, multiple `+`, `+` not at start | 7–15 digits after stripping spaces |
| Location | yes | letters any script, digits, spaces, `, . - / ( )` | `<>{}` and script/markup | 2–100 |
| Message | no | any printable text including Unicode and punctuation, line breaks | markup is stored and sent as plain text (never rendered) | ≤ 2,000 |
| Code (captcha) | yes | the displayed code, case-insensitive | wrong, expired or reused code | 5 |

## Checkout (WooCommerce billing/shipping)

| Field | Required | Rule |
|---|---|---|
| First / last name | yes | as Name above, 1–50 each |
| Email | yes | as Email above |
| Phone | yes | as Phone above |
| Address | yes | 5–150, letters/digits/space and `, . - / #` |
| City | yes | 2–60, letters any script, spaces, `-` |
| Emirate | yes | one of the WooCommerce UAE state options only |
| Postal code | no (UAE has none) | if entered: digits, ≤ 10 |
| Coupon | no | WooCommerce validation; invalid or expired codes show the WooCommerce notice |
| Terms checkbox | yes | must be ticked |

## Product review form

| Field | Required | Rule |
|---|---|---|
| Rating | yes | integer 1–5 |
| Feedback | yes | 10–1,000 characters, plain text |
| Name / email (guests, WooCommerce) | yes | as above |

## Mandatory negative cases (every text field)

| # | Input | Expected |
|---|---|---|
| N1 | empty | required-field error |
| N2 | spaces only | treated as empty |
| N3 | `<script>alert(1)</script>` | rejected (name/phone/email/location) or stored and shown as inert text (message), never executed |
| N4 | `' OR '1'='1` / `"; DROP TABLE wp_users; --` | rejected by the field rules or stored as text; no SQL error, no change in behaviour |
| N5 | 1 character over the maximum | blocked or rejected with an error |
| N6 | exactly the maximum / minimum | accepted |
| N7 | Unicode (Arabic, accented Latin, emoji in message) | accepted where the field allows letters; emoji only in message |
| N8 | CR/LF in name or email | rejected (prevents email header injection) |
| N9 | double submit | one submission only (button disabled, server-side token or duplicate check) |
| N10 | missing or invalid nonce | rejected with a safe error |
| N11 | honeypot filled / submitted faster than the time trap | silently discarded |
| N12 | JavaScript disabled | server-side validation still enforces every rule |

Record each case as PASS / FAIL / N/A with evidence in `docs/QA_REPORTS/`.
