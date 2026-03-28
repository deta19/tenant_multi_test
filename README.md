# After you get the code

## Setup

### Install dependencies

```bash
composer install
```

---

##  Database setup

### Run migrations

```bash
php artisan migrate
```

### Seed database

```bash
php artisan db:seed --class=TenantSeeder
php artisan db:seed --class=CompanySeeder
php artisan db:seed --class=InvoiceSeeder
```

---

##  API Requests

###  Required Headers (for all requests)

```
X-API-KEY: tenant1apikey
Content-Type: application/json
```

---

##  Get all invoices

### Request

```
GET http://localhost:8000/api/invoices
```

### Curl

```bash
curl -X GET http://localhost:8000/api/invoices \
  -H "X-API-KEY: tenant1apikey"
```

---

##  Get single invoice

### Request

```
GET http://localhost:8000/api/invoices/1
```

### Curl

```bash
curl -X GET http://localhost:8000/api/invoices/1 \
  -H "X-API-KEY: tenant1apikey"
```

---

##  Create invoice

### Request

```
POST http://localhost:8000/api/invoices
```

### Body

```json
{
    "company_id" : 1,
    "description": "Website Development",
    "qty": 10,
    "units": "hours",
    "unit_price": 50
}
```

### Curl

```bash
curl -X POST http://localhost:8000/api/invoices \
  -H "X-API-KEY: tenant1apikey" \
  -H "Content-Type: application/json" \
  -d '{
    "description": "Website Development",
    "qty": 10,
    "units": "hours",
    "unit_price": 50
  }'
```

---

## ✏️ Update invoice

### Request

```
PUT http://localhost:8000/api/invoices/1
```

### Body

```json
{
  "qty": 20
}
```

### Curl

```bash
curl -X PUT http://localhost:8000/api/invoices/1 \
  -H "X-API-KEY: tenant1apikey" \
  -H "Content-Type: application/json" \
  -d '{
    "qty": 20
  }'
```

---

##  Delete invoice

### Request

```
DELETE http://localhost:8000/api/invoices/1
```

### Curl

```bash
curl -X DELETE http://localhost:8000/api/invoices/1 \
  -H "X-API-KEY: tenant1apikey"
```

---

##  Notes

* All requests require a valid `X-API-KEY`
* Requests are rate-limited per tenant
* `tenant_id` is automatically resolved from the API key
* `total` is calculated automatically (`qty * unit_price`)

---

##  Quick test flow

1. Create invoice (POST)
2. Fetch all invoices (GET)
3. Update invoice (PUT)
4. Delete invoice (DELETE)

---

Happy testing 🚀


##. Explicați cum ați separat logica pentru shared vs dedicated DB și cum ați prevenit race conditions.
* baza de date shared are tenants and incoices
* baza de date dedicated are companii si are datele salvate in tabelul tenant de pe shared impreuna cu host, user si pass. La request se preiau inforamtiile din bd si in functie de tenand se face apel si la baza de date dedicata
* ai in .env variabile atat pt baza de date shared cat si cea ce proba tip dedeicated
* race conditions a fost reparat folosind "Locking dîn Laravel" si un sistem de credite
