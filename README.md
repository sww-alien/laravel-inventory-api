Quick Setup
Install: composer install
Configure: cp .env.example .env and set DB
Initialize: php artisan migrate:fresh --seed
Test: php artisan test


Key Features
Mass Assignment: Product and Supplier models use $fillable for security.
API Wrapper: Responses are wrapped in data via ProductResource.
Soft Deletes: Products are moved to "Trash" instead of permanent deletion.
Syncing: Efficient many-to-many sync between Products and Suppliers.


Testing Focus
Endpoint: POST /api/products.
Auth: Tests cover both guest and authenticated users.
Assertions: Use data.name to match the JSON Resource structure.
DB State: Verifies database persistence after API calls

Summary of Fixes
Factory: Completed SupplierFactory with name and contact_email.
Migrations: Fixed duplicate deleted_at column issues.
Logic: Fixed Product::create() by enabling $fillable attributes.