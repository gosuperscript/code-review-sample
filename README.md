# Shift Cover

Pay-as-you-go insurance for self-employed delivery drivers.

## The product

Our customers are self-employed couriers who take shifts through a delivery app. Cover is priced and paid per shift, instead of through a yearly policy.

- Each driver holds a prepaid balance with us, funded by card payments in our app.
- Cover attaches to each shift. The shift's premium, plus Insurance Premium Tax, is deducted from the balance.
- The delivery partner reports the previous day's completed shifts to us in a file every morning.
- Drivers can check their balance and its history in the app.
- At month end we settle the premium collected with the insurer, using the **insurer statement**.

## The code

This repository holds the domain core only. Infrastructure (database, card payments, the platform file import) lives elsewhere and plugs in through the interfaces here.

| Area | What lives there |
| --- | --- |
| `src/Shifts` | `ReportedShift`: one row of the platform's daily shift file |
| `src/Wallets` | `Wallet` and the `Wallets` repository, plus `TopUpWallet` for card top-ups |
| `src/Rating` | `Rater`: prices a shift. `RateCard` is the insurer's published hourly rates |
| `src/Insurer` | `InsurerStatement`: the premium and tax we owe the insurer |
| `src/Clock` | `Clock`, so time can be fixed in tests |

In-memory implementations of each repository are used in tests.

## Getting started

Requires PHP 8.3 or later and Composer.

```bash
composer install
composer test
```
