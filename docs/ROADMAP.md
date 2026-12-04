# Live Auction Roadmap

No dates yet. Sizes are rough: S is days, M is a couple of weeks, L is several weeks. We set dates after stage 0 and after we know the team's weekly hours.

## Stage 0: Decisions and checks (start now, runs next to stage 1)

Size: S. These gate the payment work, not the rest of the build.

- [ ] Ask Paystack and Flutterwave: can they hold funds until we release them, take bank transfer and cards, and pay out to sellers? What are the fees?
- [ ] Book a short call with a Nigerian lawyer: holding customers' money, consumer protection, data protection, terms of use.
- [ ] Decide the launch fee and whether sellers see it as a line.
- [ ] Pick starting categories. Suggested: appliances, phones, laptops, TVs, generators, gaming.
- [ ] Start a spreadsheet of past sales: item, brand, age, condition, asking price, final price, days to sell. This feeds the price guide.
- [ ] Set up the repo, environments and a basic Laravel project.

Done when: payment partner chosen, lawyer feedback in hand, repo running.

## Stage 1: Foundation

Size: M.

- [ ] Sign up and sign in with phone number and OTP.
- [ ] Profiles, seller verification (ID), city on every user.
- [ ] Categories and condition checklists per category.
- [ ] Create a listing with photos (resized), condition grade, seller amount, sale type.
- [ ] Admin panel (Filament): review queue, approve, reject, ask for more.
- [ ] Browse, search, category filter, product page. Fairly used label and grade everywhere.
- [ ] PWA basics: manifest, install prompt, fast on slow networks.

Done when: a seller can list an item, an admin can approve it, and a buyer can find it on a phone.

## Stage 2: Auction engine (the heart)

Size: M. Start as soon as stage 1 listings work.

- [ ] Bids with increments, binding bids, anonymous bidder IDs.
- [ ] Database transaction and row lock for every bid.
- [ ] Soft close and auction closing by scheduled job.
- [ ] Live updates with Reverb: current bid, time left, outbid alerts.
- [ ] Buy Now on the same listing, which ends the auction.
- [ ] Self-bidding blocks. Full bid log.
- [ ] My bids screen.
- [ ] Automated tests for every rule A1 to A9.

Done when: a test auction with many simulated bidders behaves correctly, including two bids at the same moment.

## Stage 3: Payment hold and orders

Size: M. Build behind the `PaymentProvider` interface with the fake provider first, then connect the real partner.

- [ ] Pay into hold after a win or Buy Now. Two-hour deadline for auction winners.
- [ ] Payment webhooks, idempotent. Never trust screenshots.
- [ ] Order states: held, handed over, confirmed, paid out.
- [ ] Handover screen: contact shared only after payment, approve or reject with photos.
- [ ] 24-hour auto release.
- [ ] Disputes and admin decision: refund or release. Payout to the seller.
- [ ] Strikes: winner not paying, seller not handing over.
- [ ] Notifications by app, SMS and WhatsApp.

Done when: a real small purchase goes from bid to payout with real money and a real partner.

## Stage 4: Awka pilot

Size: M. This is where we learn if it works.

- [ ] Founder lists real items from his network. Invite a small group of known buyers.
- [ ] Post live auctions into the Awka Facebook gadget and property groups and WhatsApp status. Link back to the app.
- [ ] Talk to student sellers around UNIZIK, especially near the end of session.
- [ ] Recruit a few technicians and resellers as bidders and as vetted sellers.
- [ ] Review every sale and every dispute by hand.

Metrics to watch from day one:
- Bids per auction. The target is at least 3 serious bidders.
- Share of items sold.
- Days from listing to sale.
- How far above the seller amount items sell.
- Winners who fail to pay.
- Disputes per 100 sales.

Done when: we have enough real sales to know whether bidding helps sellers, and no unresolved payment problems.

## Stage 5: Thursday event, ratings, price guide

Size: M.

- [ ] Thursday event page: preview, countdown, reminders.
- [ ] Ratings for buyers and sellers.
- [ ] Price guide from real completed sales.
- [ ] Optional deposits for high-value items, if fake bidding is a real problem.
- [ ] "Technician checked" badge for phones and laptops, if the pilot shows demand.

## Stage 6: Growth

Size: L.

- [ ] Onitsha and Nnewi with a trusted local lead in each.
- [ ] Lagos pilot led by the founder's colleague, after Awka metrics are healthy.
- [ ] Repeat-seller tools and agreements for dealers.
- [ ] Wrap the PWA with Capacitor for the app stores.
- [ ] Look at hidden reserves, instant dealer offers and delivery partners.

## Risks to watch all the way

- Too few bidders in a small city.
- Bidder rings among regulars.
- Stolen or misdescribed items.
- Buyers and sellers going around the platform.
- Payment partner rules and customer-money regulation.
