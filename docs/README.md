# Live Auction

Bid on fairly used goods near you. A trusted marketplace for fast, fair resale in Nigeria, starting in Awka.

Status: planning done, build starting. "Live Auction" is the working name.

## Why this exists

People often need cash fast, so they sell good items cheaply to the first buyer. They only reach a few people through WhatsApp, friends or Facebook groups.

Real example from Awka: a student sells a used iPhone 12 (128GB) for ₦100,000 in a Facebook group. A technician buys it, fixes the screen for about ₦60,000, and resells it for more. If many buyers could see that phone and bid, the owner might get ₦120,000 or more.

Live Auction gives the seller that crowd, and gives the buyer a safe way to pay.

## What it is

A mobile-first web app (PWA) with three ways to sell. Everything sold is fairly used. New items are not allowed.

| Way to sell | How it works |
|---|---|
| Buy Now | Fixed price. A buyer can buy at any time. |
| Quick Auction | Seller starts it any time. 6, 12, 24 or 48 hours. Optional Buy Now price on the same listing. |
| Thursday Live Auction | A weekly event. Items are previewed first, then buyers compete at one time. More events later if demand grows. |

Bidding is the main feature and leads the front page. Buying safely is what makes bidding worth doing.

## Prices

1. **Seller amount.** The seller types what they want to receive.
2. **Buyer price.** Seller amount plus the platform fee. Buyers see one price.
3. **Price guide.** A typical resale range from real completed sales. It is a guide, not a rule. Do not use asking prices from other sites as market value.

Launch fee: a flat ₦3,000 per completed sale. This is an example. Confirm after real payment fees are known.

## Transaction rules (source of truth)

### Auctions
- A1. Bidding opens at the seller amount plus the fee. No hidden reserve in version 1.
- A2. A bid must beat the current bid by the step: ₦1,000 under ₦100,000, ₦2,000 under ₦500,000, ₦5,000 above.
- A3. A bid in the last 2 minutes extends the clock by 2 minutes (soft close).
- A4. Bids are binding.
- A5. The winner has 2 hours to pay. If not, the winner gets a strike and the runner-up is offered the item at their own bid.
- A6. Strikes: first is a warning, second is a 30-day bidding break, third is removal.
- A7. After the first bid, a seller cannot withdraw unless there is a proven problem. If a sold item is not handed over, the buyer is refunded and the seller gets a strike.
- A8. Sellers, staff, the founder and linked accounts cannot bid on their own listings. Bidders show as anonymous IDs. Every bid is logged.
- A9. No bids: the seller can relist free, lower the amount, or switch to Buy Now.
- A10. Watch for bidder rings in a small city, where regular bidders agree not to outbid each other. Review unusual patterns in the admin.

### Money and handover
- M1. The buyer pays first. The money is held by a licensed payment partner. We never hold customer money ourselves and we do not build a wallet.
- M2. Contact details are shared only after payment is held.
- M3. Handover is pickup or local delivery inside the same city. The buyer checks the item at handover.
- M4. The buyer approves, and the seller is paid. With no reply 24 hours after handover, payment releases automatically.
- M5. If the item is not as described, the buyer rejects it with photos and a reason. The money stays held. An admin decides within 48 hours: refund or release.
- M6. Payment is confirmed only from the payment provider's webhook, never from screenshots or transfer alerts.

### Trust
- T1. Curated launch. The founder vets the first sellers and items. Open signup comes later.
- T2. Sellers verify phone number and ID. Phones and laptops need a serial number or IMEI.
- T3. Every listing has a condition grade (Like new, Good, Fair) and a category checklist. Faults must be listed.
- T4. Every listing is approved by an admin before it goes live. Target: a few hours.
- T5. Idea for later: a "Technician checked" badge for phones and laptops tested at a partner shop.

## Launch market

- **Awka first**, then Onitsha and Nnewi, then other cities. Same app and same rules in every city. Each city has a trusted local lead.
- **Supply:** students leaving school or moving, people needing quick cash, technicians and resellers, and the founder's existing network.
- **Demand:** buyers in Facebook groups such as the Awka gadget and property groups, and resellers who repair and resell.
- Pickup and delivery stay inside one city. No nationwide shipping.

## Tech stack (proposed)

| Part | Choice |
|---|---|
| Backend | Laravel on PHP 8.3 or newer |
| Database | MySQL or PostgreSQL |
| Queues and jobs | Redis with Laravel queues and scheduler (auction closing, payment deadlines) |
| Live bids | Laravel Reverb (websockets) |
| Front end | Blade with Livewire and Alpine, mobile-first, installable as a PWA |
| Admin | Filament |
| Payments | Paystack or Flutterwave behind a `PaymentProvider` interface. A fake provider is used in development and tests. |
| Notifications | App, SMS and WhatsApp through Laravel notification channels |
| Images | Object storage (S3-compatible), resized on upload |
| Later | Wrap the PWA with Capacitor for the Play Store and App Store. The backend stays the same. |

Confirm current package versions when the project is scaffolded.

## Engineering rules

- Money is stored as integers in kobo. Never floats.
- Place a bid inside a database transaction that locks the auction row. Two bids at the same moment must never both win.
- Use the server clock only. Never trust the phone's time.
- Close auctions with a scheduled job and a delayed job at the end time. Closing must be safe to run twice.
- Webhook handling is idempotent. The same payment event twice changes nothing the second time.
- Every record that belongs to a place has a `city_id`.
- Keep an audit log for every money event and admin action.
- Bid logic needs automated tests: increments, soft close, simultaneous bids, winner payment timeout, runner-up offer.
- Collect the minimum personal data. Follow Nigerian data protection law.

## Domain model (first draft)

User, SellerProfile, City, Category, Listing, ListingPhoto, ChecklistAnswer, Auction, Bid, Order, Payment, Payout, Dispute, Strike, Rating, Notification, AuditLog.

### State machines

- **Listing:** draft, pending_review, live, sold, ended_no_sale, removed.
- **Auction:** live, closing, closed_won, closed_no_bids.
- **Order:** awaiting_payment, paid_held, handed_over, confirmed, paid_out. Branches: payment_expired (offer to runner-up), rejected, in_dispute, refunded, released.

## Not in version 1

Wallet, warehouse, nationwide delivery, hidden reserve prices, bid deposits, native apps, financing, new (unused) items.

## Open decisions

1. Payment partner: can it hold funds, take bank transfer and cards, and pay out to sellers?
2. Lawyer review: holding customers' money, consumer protection, data protection.
3. Platform fee level, and whether sellers see the fee as a separate line. The prototype shows sellers only what they receive.
4. Starting categories.
5. Final name and brand.

## Docs

- `ROADMAP.md`: build stages, tasks and what done means.
- A clickable prototype exists with sample data. Share its link separately.
