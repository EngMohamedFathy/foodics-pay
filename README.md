# Foodics Pay

A high-performance Laravel-based solution for receiving money via bank webhooks and sending money via standardized XML payment requests.

## 1- Features:

### Core Functionality
- **Bank Webhook Processing**: Parse and process transactions from multiple bank formats
- **Payment XML Generation**: Generate standardized XML for money transfers
- **Duplicate Detection**: Prevent duplicate transactions using multi-layer validation
- **Async Processing**: Queue-based processing for high throughput
- **Extensible Architecture**: Easy to add new bank parsers and payment formats

### Performance & Reliability
- **High Throughput**: Process 1000+ transactions in under 5 seconds
- **Memory Efficient**: Optimized for large webhook payloads
- **Fault Tolerant**: Comprehensive error handling and retry mechanisms
- **Scalable Design**: Horizontally scalable architecture

## 2- Architecture:

### Design Patterns
| Pattern | Implementation | Purpose |
|---------|----------------|---------|
| **Strategy Pattern** | `BankWebhookParserInterface` | Multiple bank format parsers |
| **Factory Pattern** | Parser resolution based on bank type | Dynamic parser selection |
| **Observer Pattern** | Laravel Events & Listeners | Decoupled processing |
| **Builder Pattern** | `PaymentXmlBuilder` | XML generation |
| **Repository Pattern** | Service layer abstraction | Data access abstraction |
| **DTO Pattern** | `TransactionData`, `PaymentRequestData` | Type-safe data transfer |

### Technology Stack
- **Framework**: Laravel 12
- **Queue**: Redis
- **Database**: MySQL
- **Cache**: Redis
- **Testing**: PHPUnit with feature and performance tests


## 3- Installation:

### Prerequisites
- PHP 8.2+
- Composer
- MySQL
- Redis

### Setup
```bash
# Clone repository
git clone https://github.com/EngMohamedFathy/foodics-pay.git
cd foodics-pay

# Install dependencies
composer install

# Environment setup
cp .env.example .env
php artisan key:generate

# Configure environment variables
EDITOR .env

# Run migrations
php artisan migrate

# Start queue worker
php artisan queue:work --queue=webhooks,default

# Start server local
php artisan serve --port=8000
```

### Testing
```bash
# Run all tests
php artisan test

# Run load test with about 1000 request in same time
php artisan test --filter=LargeWebhookProcessingTest
```

## 4- APIs Documentation: 
### *Check postman_collection.json file for apis documentation*
### 1. Process Bank Webhook
#### Endpoint: POST /webhook/{bankType}
```bash
curl -X POST \
  https://yourdomain.com/api/v1/webhook/foodics \
  -H "Content-Type: application/json" \
  -d '{
    "content": "20250615156,50#202506159000001#note/debt payment\n20250615200,00#202506159000002#note/salary payment"
  }'
```

### 2. Generate Payment XML
#### Endpoint: POST /payment/generate-xml
```bash
curl -X POST \
  https://yourdomain.com/api/v1/payment/generate-xml \
  -H "Content-Type: application/json" \
  -H "Accept: application/xml" \
  -d '{
    "reference": "e0f4763d-28ea-42d4-ac1c-c4013c242105",
    "date": "2025-02-25 06:33:00+03",
    "amount": 177.39,
    "currency": "SAR",
    "sender_account_number": "SA6980000204608016212908",
    "receiver_bank_code": "FDCSSARI",
    "receiver_account_number": "SA6980000204608016211111",
    "beneficiary_name": "Jane Doe",
    "notes": ["Invoice payment", "Q1 2025"],
    "payment_type": "421",
    "charge_details": "RB"
  }'
```
## 5- Next Steps:
### 1. Docker & Docker Compose Setup.
