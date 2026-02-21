# Kravchuk_MobileCoupon - Magento 2 Recruitment Task

## Overview
This module extends Magento 2's sales rule functionality by introducing a mobile-exclusive attribute for coupons. It allows administrators to restrict specific promotions to the mobile app while ensuring security and cross-platform persistence.

## Features
* **Custom Data Schema:** Adds `on_mobile` to `salesrule` and `is_mobile_coupon_applied` to `quote` via Declarative Schema.
* **Admin UI:** Integration into the "Cart Price Rule" form with dynamic visibility logic (only shows when a coupon code is required).
* **Security Validation:** Intercepts both API and Controller-based coupon applications to verify the `X-Mobile-App` security header.
* **GraphQL Persistence:** Extends the `Cart` type with `is_mobile_coupon_applied` to allow the mobile app to track status via the API.
* **REST API:** Provides a dedicated repository and endpoints for managing mobile-exclusive rules via Swagger.
* **Maintainability:** Uses Plugins and Extension Attributes to avoid modifications to core Magento files.

---

## Technical Highlights

### 1. Multi-Layer Validation
The module ensures "Mobile Only" coupons cannot be applied via the web frontend through two main entry points:
- **`CouponManagementPlugin`:** Protects the Service Contract layer (used by APIs and GraphQL).
- **`CouponPostPlugin`:** Protects the standard Magento Frontend Controller (`checkout/cart/couponPost`) to ensure complete coverage.

### 2. Persistence & Synchronization
To fulfill the requirement that app-applied coupons remain valid on the web:
- The module tracks the mobile-application state using a custom attribute on the `quote`.
- A **QuoteRepository Plugin** ensures this state is correctly loaded into Extension Attributes and persisted to the database across sessions.

### 3. REST API Endpoints
Endpoints are defined under the `Kravchuk_MobileCoupon::mobile_coupons_manage` ACL:
- **GET** `/V1/mobile-rules`: Lists all current mobile-only rules.
- **POST** `/V1/mobile-rules/:ruleId`: Marks a rule as mobile-only.
- **DELETE** `/V1/mobile-rules/:ruleId`: Removes the mobile-only restriction.

### 4. GraphQL Integration
The `is_mobile_coupon_applied` field is added to the `Cart` object. This allows mobile clients to verify if a restricted coupon is currently active on the quote after a resolution.

---

## Installation

1. Copy the module to `app/code/Kravchuk/MobileCoupon`.
2. Run the following commands:
```bash
bin/magento module:enable Kravchuk_MobileCoupon
bin/magento setup:upgrade
bin/magento setup:di:compile
