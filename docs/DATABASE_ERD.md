# Database ERD (logical)

## users

- id, name, email, password, role, preferred_language, is_active, timestamps

## categories

- id, slug, name_en, name_km, description_en, description_km, is_active, sort_order, timestamps

## tickets

- id, ticket_number (unique), student_id → users, category_id → categories  
- assigned_to → users, assigned_by → users  
- title, description, location, status  
- submitted_at, assigned_at, resolved_at, closed_at, timestamps

## ticket_attachments

- id, ticket_id → tickets, uploaded_by → users  
- file_path, original_filename, mime_type, file_size, attachment_type (issue|resolution)

## ticket_status_histories

- id, ticket_id, changed_by, previous_status, new_status, note, created_at

## activity_logs

- id, user_id, action, subject_type, subject_id, description, metadata, ip_address, created_at

## system_settings

- id, key (unique), value, timestamps

## Relationships

- User 1—* Ticket (as student)
- User 1—* Ticket (as assignee)
- Category 1—* Ticket
- Ticket 1—* TicketAttachment
- Ticket 1—* TicketStatusHistory
