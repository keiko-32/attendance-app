```mermaid
erDiagram


users {
bigint_unsigned id PK
varchar_255 name
varchar_255 email UK
timestamp email_verified_at
varchar_255 password
boolean admin_status
varchar_100 remember_token
timestamp created_at
timestamp updated_at

}

breaks {
bigint_unsigned id PK
bigint_unsigned attendance_record_id FK
time break_in
time break_out
timestamp created_at
timestamp updated_at
}

attendance_correct_requests {
bigint_unsigned id PK
bigint_unsigned user_id FK
bigint_unsigned attendance_record_id FK
time clock_in
time clock_out
varchar_255 comment
varchar_255 status
timestamp created_at
timestamp updated_at
}

correct_request_breaks{
bigint_unsigned id PK
bigint_unsigned attendance_correct_request_id FK
time break_in
time break_out
timestamp created_at
timestamp updated_at
}

attendance_records {
bigint_unsigned id PK
bigint_unsigned user_id FK
date date
time clock_in
time clock_out
varchar_255 comment
timestamp created_at
timestamp updated_at
}

users ||--o{attendance_records : "has many"
attendance_records ||--o{breaks : "has many"
users ||--o{attendance_correct_requests : "has many"
attendance_records ||--o{attendance_correct_requests : "has many"
attendance_correct_requests ||--o{correct_request_breaks : "has many"
```
