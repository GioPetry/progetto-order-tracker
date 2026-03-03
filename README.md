## Progetto Order Tracker API & Dashboard
    Un sistema gestionale per il tracciamento degli ordini e dei clienti, sviluppato come test tecnico.

## Requisiti soddisfatti
- **Gestione Clienti (Client):** 
    CRUD completo con protezione Soft Delete (gli ordini rimangono salvati anche se il cliente viene rimosso).
- **Gestione Ordini (Order):** 
    Creazione e avanzamento stati.
- **Logica di Business:**  
    Transizioni di stato controllate (es. non si può tornare da 'completato' a 'in attesa'); ordini 'completati' o 'annullati' diventano immutabili.
- **Interfaccia Responsive:** 
    Ottimizzata per Tablet e Mobile tramite Tailwind CSS.
- **API RESTful:** 
    Endpoints protetti per integrazioni esterne.

## Tech Stack
- **Framework:** Laravel 11
- **Database:** SQLite (default)
- **Frontend:** Laravel Breeze (Blade + Tailwind CSS)
- **Auth:** Sanctum (per le API)

## Installazione e Setup
    git clone https://github.com/GioPetry/progetto-order-tracker
    cd progetto-order-tracker
    composer install
    npm install && npm run build
    cp .env.example .env
    php artisan key:generate
    php artisan migrate:fresh --seed
    php artisan serve

## Credenziali di Test
    Email: admin@selexi.com
    Password: assumete_gio

## API Endpoints (Esempi)
    Tutte le API richiedono l'header Accept: application/json e autenticazione Sanctum.

    GET /api/clients: Elenco clienti.

    GET /api/clients/{id}/orders: Ordini di un cliente specifico.

    PATCH /api/orders/{id}/status: Aggiornamento stato (Payload: {"status": "completato"}).

## Testing
    php artisan test
