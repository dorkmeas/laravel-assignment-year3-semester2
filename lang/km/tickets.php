<?php

return [
    'status' => [
        'submitted' => 'បានដាក់ស្នើ',
        'under_review' => 'កំពុងពិនិត្យ',
        'assigned' => 'បានចាត់តាំង',
        'in_progress' => 'កំពុងដំណើរការ',
        'resolved' => 'បានដោះស្រាយ',
        'closed' => 'បានបិទ',
    ],
    'messages' => [
        'submitted' => 'សំណើ :number ត្រូវបានដាក់ស្នើដោយជោគជ័យ។',
        'status_updated' => 'បានធ្វើបច្ចុប្បន្នភាពស្ថានភាព។',
        'assigned' => 'បានចាត់តាំងបុគ្គលិកដោយជោគជ័យ។',
        'resolved' => 'បានសម្គាល់ថាដោះស្រាយរួច។',
        'closed' => 'បានបិទសំណើ។',
    ],
    'notes' => [
        'submitted' => 'សិស្សបានដាក់ស្នើសំណើ។',
        'assigned_to' => 'ចាត់តាំងទៅ :name',
        'resolved' => 'ការងារបានបញ្ចប់។',
    ],
    'errors' => [
        'invalid_transition' => 'មិនអាចផ្លាស់ប្តូរពី :from ទៅ :to បានទេ។',
        'invalid_assignee' => 'អ្នកប្រើដែលជ្រើសមិនមែនជាបុគ្គលិកសកម្មទេ។',
        'unauthorized_assign' => 'អ្នកមិនមានសិទ្ធិចាត់តាំងសំណើទេ។',
        'not_assigned' => 'សំណើនេះមិនត្រូវបានចាត់តាំងឱ្យអ្នកទេ។',
        'unauthorized_transition' => 'អ្នកមិនមានសិទ្ធិផ្លាស់ប្តូរស្ថានភាពនេះទេ។',
    ],
    'title' => 'ចំណងជើង',
    'description' => 'ការពិពណ៌នា',
    'category' => 'ប្រភេទ',
    'location' => 'ទីតាំង',
    'reference' => 'លេខយោង',
    'submit' => 'ដាក់ស្នើ',
    'history' => 'ប្រវត្តិស្ថានភាព',
    'evidence' => 'ភស្តុតាងដោះស្រាយ',
    'issue_photos' => 'រូបភាពបញ្ហា',
];
