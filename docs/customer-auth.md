# Customer mobile access

Choose Account in the storefront header to open the mobile OTP dialog. Successful verification opens /account for new and returning customers. The dashboard links to basic details and KYC. Open /api/documentation for Swagger. Admin and staff accounts use /admin/login and cannot use the customer endpoints.

## Local development   

In local and testing environments with no OTP_SMS_URL, request a code and enter 444444. No SMS is sent. Use only synthetic customers and masked test images. Anyone who knows the fixed code and a customer mobile number can access that account. Keep this environment private.

## Mobile API

Use HTTPS with Accept set to application/json. Responses contain message, status and data. Read validation errors from data.errors. Send JSON except for document upload.

1. POST /api/v1/auth/otp/send with {"phone":"9876543210"}. Use an Indian mobile number. Wait 60 seconds before resending.
2. POST /api/v1/auth/otp/verify with phone and otp as strings. Verification creates a new customer if needed. The code expires in five minutes, after five wrong attempts or on successful use.
3. Send Authorization: Bearer <data.access_token> on subsequent requests. In Swagger use Authorize and paste the token only. The JWT expires after 24 hours or when the server cache is cleared.
4. GET /api/v1/auth/me returns data.user.kyc_status. For details, PUT /api/v1/account/details with name, date_of_birth (YYYY-MM-DD), address and optional email. Changing verified identity details requires review again.
5. For upload or rejected, POST /api/v1/account/kyc as multipart form data with `aadhaar_front` and `aadhaar_back` (two distinct masked images, JPG/PNG, up to 4 MB each), last_four (four digits as text) and consent=1. Admin review uses the name and date of birth saved in Basic details. Enter the last four digits manually and check both previews for proper masking. Never send a full Aadhaar number or an uncovered QR code.
6. For pending, wait for the admin review at /admin/kyc. Only admins can review. Rejections return data.user.kyc_reason from /auth/me. Verified customers can request a plan. Approval does not create a financial commitment automatically.
7. POST /api/v1/auth/logout revokes this token.

## SMS deployment

Run the customer verification migration and use a private storage volume. Configure OTP_SMS_URL with an HTTPS endpoint and OTP_SMS_TOKEN with a bearer token. The endpoint must accept JSON fields phone (+91 prefix) and otp and return a 2xx status on acceptance. Test delivery before setting MOBILE_OTP_ENABLED=true outside local/testing. Refresh cached Laravel configuration and routes after deployment. Without these settings the existing production password workflow stays active. The supplied OpenAPI document describes the mobile workflow.

The review is manual. Both images are encrypted on the local private disk while pending and removed after approval or rejection. Earlier front-only submissions must be resubmitted with both sides. The browser does not detect exposed numbers. Use only masked images. Set a retention and cleanup process for abandoned reviews and backups before handling real customer documents.
