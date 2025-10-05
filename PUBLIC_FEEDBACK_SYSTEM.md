# Public Feedback System

This document describes the public feedback system implemented for SpotNet that allows customers to submit feedback and reviews for operators.

## Overview

The feedback system provides a simple web form accessible via a public URL that allows customers to:
- Rate their experience (1-5 stars)
- Submit written feedback
- Optionally make their review public
- View existing public reviews for the operator

## Routes

### GET `/f/{code}`
Displays the feedback form for a voucher or session.

**Parameters:**
- `code` - Voucher code or session identifier

**Response:** Blade view with feedback form

### POST `/f/{code}`
Processes the feedback submission.

**Parameters:**
- `code` - Voucher code or session identifier
- `rating` - Integer between 1-5 (required)
- `category_id` - Optional feedback category ID
- `message` - Optional feedback message (max 1000 characters)
- `contact_phone` - Optional phone number for follow-up
- `is_public` - Boolean to make review public

**Response:** Redirects to thanks page with rating summary

### GET `/f/{code}/thanks`
Shows the thank you page with operator rating summary.

## Database Schema

### Feedback Table
- `id` - UUID primary key
- `session_id` - UUID reference to session
- `voucher_id` - UUID reference to voucher
- `operator_id` - UUID reference to operator
- `rating` - Integer (1-5)
- `category_id` - UUID reference to feedback category
- `message` - Text field for feedback message
- `contact_phone` - String for phone number
- `private_to_admin` - Boolean flag
- `ip_address` - String for tracking
- `user_agent` - String for tracking
- `created_at` - Timestamp
- `updated_at` - Timestamp

### Operator Reviews Table
- `id` - Integer primary key
- `operator_id` - UUID reference to operator
- `feedback_id` - UUID reference to feedback
- `rating` - Integer (1-5)
- `review_text` - Text field for review content
- `is_public` - Boolean flag
- `created_at` - Timestamp
- `updated_at` - Timestamp

### Operators Table
- `show_reviews_public` - Boolean flag to control public review visibility

## Features

### Public Review Display
- Shows existing public reviews if operator has `show_reviews_public` enabled
- Displays average rating and total review count
- Shows recent reviews with ratings and comments

### Feedback Form
- Interactive star rating system
- Optional feedback categories
- Message field with character limit
- Option to make review public
- Contact information field

### Thank You Page
- Confirmation message
- Operator rating summary with star display
- Average rating calculation
- Total review count
- Information about what happens next

## Usage Example

1. **Customer receives voucher code**: `TEST1234`
2. **Customer visits feedback URL**: `https://your-domain.com/f/TEST1234`
3. **Customer fills out form**: Rates experience, adds comments, chooses public/private
4. **System processes feedback**: Stores in database, creates public review if requested
5. **Customer sees confirmation**: Thank you page with rating summary

## Test Data

The system includes a seeder (`FeedbackTestDataSeeder`) that creates:
- Test operator with public reviews enabled
- Test voucher with code `TEST1234`
- Sample feedback categories
- Sample feedback and reviews

To create test data:
```bash
php artisan db:seed --class=FeedbackTestDataSeeder
```

Then visit: `http://your-domain/f/TEST1234`

## Security Considerations

- No authentication required (public access)
- IP address and user agent tracking
- Input validation and sanitization
- Rate limiting via middleware
- CSRF protection on forms

## Integration with Flutter App

The Flutter app can generate feedback URLs using:
```dart
final feedbackUrl = 'https://api.spotnet.africa/f/$voucherCode';
```

The URL can be:
- Shared with customers via SMS/email
- Displayed in the app
- Opened in web browser using `url_launcher`

## Customization

### Styling
- Views use Tailwind CSS classes
- Responsive design for mobile/desktop
- Custom star rating component
- Modern UI with proper spacing and colors

### Categories
- Feedback categories can be managed via admin panel
- Categories help organize feedback for analysis
- Optional selection in feedback form

### Public Review Settings
- Operators can enable/disable public reviews
- Controlled via `show_reviews_public` field
- Affects visibility of reviews on feedback form
