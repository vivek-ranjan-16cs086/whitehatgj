# Public storefront API v1

Use the website origin plus `/api/v1`. On a phone, use a reachable host instead of the development computer's loopback address. Use HTTPS in production. Send `Accept: application/json`. No session cookie or API key is required. These endpoints are for public data and guest submissions only.

## GET requests

Every API response includes `message`, boolean `status`, and `data`. Lists use arrays, detail responses use objects, and responses without a payload use an empty array. Errors preserve the HTTP status and set `status` to false.

```json
{"message":"Fetched successfully.","status":true,"data":[]}
```

```json
{"message":"Validation failed.","status":false,"data":{"errors":{"phone":["The phone field is required."]}}}
```
 Use product slugs for native navigation and absolute image URLs for display. Images and prices can be null. Decimal values can be strings.

| Path | Contents |
| --- | --- |
| /home | Public settings, banners, categories, new_arrivals, featured_products, offers, schemes, promises and stories |
| /categories | Active top-level categories with active children |
| /products?q=gold&sort=price-low&page=1 | `data.items` with `data.meta` (page, last_page, per_page, total), facets and categories |
| /products?q=ring&suggestions=1 | Up to six matches with name, slug and web URL. Debounce input for 300 ms and discard stale requests. |
| /products/{slug} | `data.product` and `data.related` |
| /offers | Currently active offers |
| /stores?city=Delhi | Showrooms, optionally filtered by city |
| /schemes | Active savings plans |
| /schemes/{slug} | Public plan details |
| /gold-rate | Configured gold_rate_22k and gold_rate_updated_at, when available |

Product filters include `selection` (catalogue path, default jewellery), `q` (up to 100 characters), `category` (slug), `metal`, `purity`, `occasion`, `collection_slug`, `min_price` and `max_price`. Sort by featured, newest, price-low, price-high or name. Pages contain up to 24 items.

## POST requests

Send JSON or multipart form data for file uploads. Successful writes return a message.

| Path | Required | Optional | Success |
| --- | --- | --- | --- |
| /enquiries | name, phone | email, scheme_id, message | 201 |
| /exchange | name, phone, metal (gold or silver) | estimated_weight, purity, image (up to 5 MiB) | 201 |
| /newsletter/subscribe | email | — | 200 |

Send phone numbers as strings. Validation failures return 422 with field messages in `data.errors`. Missing or unpublished details return 404. On 429 respect the Retry-After header. The public API allows 120 requests per minute per IP, including at most six form submissions per minute.

The home endpoint supplies structured database content. Static Blade layouts and editorial pages are not included. See [customer JWT authentication](customer-auth.md) and Swagger UI at `/api/documentation`. Account history, enrolment and payments remain website-only.
