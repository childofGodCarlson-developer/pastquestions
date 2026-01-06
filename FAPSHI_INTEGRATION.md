# FAPSHI Payment Integration Guide

## Overview
This application now integrates with FAPSHI payment gateway for subscription payments.

## Setup Instructions

### 1. Database Update
Run the SQL file to add FAPSHI-specific fields:
```sql
database/update_payments_fapshi.sql
```

This adds:
- `phone_number` - Phone number used for payment
- `payer_name` - Name of the payer
- `fapshi_reference` - FAPSHI transaction reference

### 2. Configuration
Update `config/app.php` with your FAPSHI details:
```php
'fapshi_payment_url' => 'https://fapshi.com/payment', // Your FAPSHI payment URL
'fapshi_api_key' => 'your_api_key_here', // If required
```

### 3. FAPSHI Payment Flow

1. **User initiates payment:**
   - User fills form with name and phone number
   - Form submits to `/payment/fapshi/initiate`
   - System creates pending payment record
   - User redirected to FAPSHI payment page

2. **FAPSHI processes payment:**
   - User completes payment on FAPSHI
   - FAPSHI redirects back with transaction details

3. **Callback handling:**
   - FAPSHI calls `/payment/fapshi/callback` (webhook)
   - System updates payment record with transaction details
   - Payment status set to 'pending' (awaiting admin activation)

4. **Admin activation:**
   - Admin reviews payment in `/admin/subscriptions`
   - Admin verifies transaction details
   - Admin activates subscription (within 5-30 minutes)
   - User subscription activated for 1 year

## Admin Subscription Management

### Access
Navigate to: `/admin/subscriptions`

### Features
- **View Pending Payments**: All payments awaiting activation
- **View Transaction Details**: Transaction ID, phone number, payer name, FAPSHI reference
- **Activate Subscription**: One-click activation after verification
- **Reject Payment**: Reject with reason if payment is invalid
- **View History**: See all completed payments

### Workflow
1. User makes payment via FAPSHI
2. Payment appears in "Pending Payments" section
3. Admin verifies:
   - Transaction ID matches FAPSHI records
   - Phone number and name are correct
   - Amount is 2000 CFA
4. Admin clicks "Activate" button
5. User subscription activated for 1 year
6. Payment moved to "Completed Payments"

## Payment Statuses

- **pending**: Payment received, awaiting admin activation
- **completed**: Payment verified and subscription activated
- **failed**: Payment rejected or failed

## Callback URL Configuration

In your FAPSHI dashboard, set the callback URL to:
```
http://localhost/pastquestions/payment/fapshi/callback
```

Or in production:
```
https://yourdomain.com/payment/fapshi/callback
```

## Manual Payment Option

Users can also submit manual payments if they prefer:
- Fill transaction ID
- Select payment method
- Admin will verify and activate manually

## Security Notes

- All payment data is stored securely
- Transaction IDs are validated
- Admin must verify before activation
- Payment records are permanent for audit trail

## Testing

1. Test payment flow with FAPSHI sandbox/test mode
2. Verify callback receives correct data
3. Test admin activation workflow
4. Verify subscription activation updates user record correctly
