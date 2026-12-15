# Testing

Recommended commands on a full PHP environment:

```bash
php artisan test
# or
./vendor/bin/pest
```

Suggested coverage:

- Auth login / inactive user
- Student creates ticket
- Admin assigns staff
- Staff resolves with evidence
- Unauthorized access to foreign tickets
- Invalid status transitions
- Attachment authorization
- Report summary calculations
- Locale switch persistence

**Packaging host:** tests were **not executed** due to missing PHP extensions.
