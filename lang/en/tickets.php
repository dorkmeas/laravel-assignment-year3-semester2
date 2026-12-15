<?php

return [
    'status' => [
        'submitted' => 'Submitted',
        'under_review' => 'Under Review',
        'assigned' => 'Assigned',
        'in_progress' => 'In Progress',
        'resolved' => 'Resolved',
        'closed' => 'Closed',
    ],
    'messages' => [
        'submitted' => 'Request :number submitted successfully.',
        'status_updated' => 'Ticket status updated.',
        'assigned' => 'Staff assigned successfully.',
        'resolved' => 'Ticket marked as resolved.',
        'closed' => 'Ticket closed.',
    ],
    'notes' => [
        'submitted' => 'Ticket submitted by student.',
        'assigned_to' => 'Assigned to :name',
        'resolved' => 'Work completed.',
    ],
    'errors' => [
        'invalid_transition' => 'Cannot change status from :from to :to.',
        'invalid_assignee' => 'Selected user is not an active staff member.',
        'unauthorized_assign' => 'You are not allowed to assign tickets.',
        'not_assigned' => 'This ticket is not assigned to you.',
        'unauthorized_transition' => 'You are not allowed to perform this status change.',
    ],
    'title' => 'Title',
    'description' => 'Description',
    'category' => 'Category',
    'location' => 'Location',
    'reference' => 'Reference',
    'submit' => 'Submit Request',
    'history' => 'Status History',
    'evidence' => 'Resolution Evidence',
    'issue_photos' => 'Issue Photos',
];
