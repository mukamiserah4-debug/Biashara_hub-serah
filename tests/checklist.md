# BiasharaHub Testing Checklist

## Database

- [ ] `schema.sql` creates `biasharahub_db` and all 13 tables.
- [ ] `seed.sql` imports three users, 12 customers, products, sales and six performance snapshots.
- [ ] Foreign keys prevent orphaned business records.
- [ ] Deleting a business cascades tenant data.

## Authentication

- [ ] Registration creates a business and owner account.
- [ ] Weak passwords are rejected.
- [ ] Invalid credentials return 401.
- [ ] Login creates a session and regenerates the session ID.
- [ ] Logout destroys the session.
- [ ] Current-user API requires authentication.

## Authorization

- [ ] A user cannot access another business's customers or payments.
- [ ] Staff cannot access admin/owner-only user management.
- [ ] State-changing requests reject missing/invalid CSRF tokens.

## Records

- [ ] Customers, suppliers, inventory and expenses support CRUD.
- [ ] Sales support items and update inventory.
- [ ] Sale deletion restores stock.
- [ ] Low-stock inventory filter identifies stock at or below reorder level.
- [ ] Search and pagination work.

## Payments

- [ ] Every payment method validates.
- [ ] M-Pesa STK creates a pending simulated payment.
- [ ] Callback updates the payment status.
- [ ] Reference and phone fields are stored.

## Marketing

- [ ] Campaign CRUD works.
- [ ] Summary totals budget, reach, leads, conversions and revenue.

## Communication

- [ ] Email requires a valid address.
- [ ] SMS requires a valid Kenyan phone number.
- [ ] Every attempt creates a message-log record.
- [ ] Provider status is simulated unless credentials are configured.

## Performance

- [ ] Sales growth uses this month versus last month.
- [ ] Customer growth uses new customers versus last month's customer total.
- [ ] Profitability is sales less COGS and expenses.
- [ ] Operational efficiency is expenses divided by sales.
- [ ] Dashboard updates monthly snapshot data.

## Reports

- [ ] CSV includes selected-month sales.
- [ ] Print action opens the browser print dialog.
- [ ] Export filename contains the selected month.

## Interface

- [ ] Mobile sidebar opens and closes.
- [ ] Layout renders business and user names.
- [ ] Alerts and loading states are understandable.
- [ ] All pages use Tailwind and shared CSS.

## Security

- [ ] Password hashes are not visible in API responses.
- [ ] SQL statements use prepared parameters.
- [ ] HTML output escapes user data.
- [ ] `.env` and SQL credentials are excluded from Git.
