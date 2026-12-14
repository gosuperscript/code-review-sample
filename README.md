# Shift Cover

Pay-as-you-go insurance for self-employed delivery drivers.

## The product

Drivers work shifts for a delivery platform and buy cover shift by shift rather than as an annual policy.

- A driver keeps a prepaid **wallet** with us and tops it up by card.
- Every **shift** a driver works is insured. The **premium** for that shift, plus Insurance Premium Tax, comes out of their wallet.
- Each morning the delivery platform sends us a file of the shifts worked the day before.
- The driver can see their balance and what has happened on it.
- Each month we pay the insurer the premium collected for its drivers, using the **insurer statement**.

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
