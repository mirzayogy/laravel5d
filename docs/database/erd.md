# Dokumentasi ERD: Toko Online Mini

## Diagram

```mermaid
erDiagram
    USERS ||--o| USER_PROFILES : "has one"
    USERS ||--o{ ORDERS : "places"
    CATEGORIES ||--o{ PRODUCTS : "contains"
    ORDERS ||--o{ ORDER_ITEMS : "has"
    PRODUCTS ||--o{ ORDER_ITEMS : "appears in"

    USERS {
        bigint id PK
        string name
        string email
        string password
    }
    USER_PROFILES {
        bigint id PK
        bigint user_id FK
        string phone
        text address
        string city
    }
    CATEGORIES {
        bigint id PK
        string name
        string slug
        text description
    }
    PRODUCTS {
        bigint id PK
        bigint category_id FK
        string name
        string sku
        int price
        int stock
    }
    ORDERS {
        bigint id PK
        bigint user_id FK
        string order_number
        string status
        bigint total_amount
        timestamp ordered_at
    }
    ORDER_ITEMS {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        int quantity
        int unit_price
        bigint subtotal
    }
```

## Daftar Tabel

### users
Tabel bawaan Laravel. Menyimpan akun pengguna.

### user_profiles
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint | Primary key |
| user_id | bigint | FK ke `users.id`, **unique** |
| phone | string(20) | Nullable |
| address | text | Nullable |
| city | string(100) | Nullable |

### categories
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint | Primary key |
| name | string | Nama kategori |
| slug | string | **Unique** |
| description | text | Nullable |

### products
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint | Primary key |
| category_id | bigint | FK ke `categories.id` (`restrictOnDelete`) |
| name | string | Nama produk |
| sku | string | **Unique** |
| price | unsigned int | Harga saat ini |
| stock | unsigned int | Default 0 |

### orders
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint | Primary key |
| user_id | bigint | FK ke `users.id` (`restrictOnDelete`) |
| order_number | string | **Unique** |
| status | string(20) | Default `pending` |
| total_amount | unsigned bigint | Total seluruh item |
| ordered_at | timestamp | Nullable |

### order_items (tabel pivot dengan data)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint | Primary key |
| order_id | bigint | FK ke `orders.id` (`cascadeOnDelete`) |
| product_id | bigint | FK ke `products.id` (`restrictOnDelete`) |
| quantity | unsigned int | Jumlah |
| unit_price | unsigned int | Harga produk saat transaksi |
| subtotal | unsigned bigint | `quantity × unit_price` |

Unique gabungan: `(order_id, product_id)`.

## Relasi Eloquent

Relasi berikut dirancang di P01 dan diimplementasikan di P02 (`app/Models`).

| Jenis | Model | Method |
|---|---|---|
| One-to-One | `User` → `UserProfile` | `User::profile()` (`hasOne`) |
| One-to-One (inverse) | `UserProfile` → `User` | `UserProfile::user()` (`belongsTo`) |
| One-to-Many | `Category` → `Product` | `Category::products()` (`hasMany`) |
| One-to-Many | `User` → `Order` | `User::orders()` (`hasMany`) |
| One-to-Many | `Order` → `OrderItem` | `Order::items()` (`hasMany`) |
| Many-to-Many + pivot | `Order` ↔ `Product` | `Order::products()` / `Product::orders()` (`belongsToMany` via `order_items`, `withPivot`) |
| Has-Many-Through | `User` → `OrderItem` lewat `Order` | `User::orderItems()` (`hasManyThrough`) |

## Contoh Penggunaan

```php
$user->profile;                          // satu profil
$user->orders;                           // semua pesanan user
$user->orderItems;                       // semua item dari semua pesanan (through)
$order->products;                        // produk dalam pesanan
$order->products->first()->pivot->quantity;
$category->products;                     // produk dalam kategori
```

Semua relasi di atas dapat dicoba dengan `php artisan shop:check`.
