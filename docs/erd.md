# LibraBook ERD

```mermaid
erDiagram
    roles ||--o{ users : has
    users ||--o{ loans : submits
    users ||--o{ loans : approves
    categories ||--o{ books : classifies
    shelves ||--o{ books : stores
    loans ||--|{ loan_details : contains
    books ||--o{ loan_details : borrowed
    loans ||--o| handovers : receives
    loan_details ||--o{ return_records : returned
    users ||--o{ handovers : records
    users ||--o{ return_records : records
    books ||--o{ book_transfers : moved
    shelves ||--o{ book_transfers : from
    shelves ||--o{ book_transfers : to
    users ||--o{ book_transfers : records
```

Tabel inti: `roles`, `users`, `categories`, `shelves`, `books`, `loans`, `loan_details`, `handovers`, `return_records`, dan `book_transfers`.
