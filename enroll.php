<?php
require_once __DIR__ . '/includes.php';

$student = require_student($conn);
$studentId = (int) $student['id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('dashboard.php');
}

if (!verify_csrf()) {
    flash_set('error', 'Your form expired', 'Please choose the event again and confirm your reservation.');
    redirect('dashboard.php');
}

$eventId = (int) ($_POST['event_id'] ?? 0);
if ($eventId <= 0) {
    flash_set('error', 'Event not found', 'Please choose an event from the dashboard and try again.');
    redirect('dashboard.php');
}

$stmt = $conn->prepare('SELECT * FROM events WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $eventId);
$stmt->execute();
$result = $stmt->get_result();
$event = $result->fetch_assoc();
$result->free();
$stmt->close();

if (!$event) {
    flash_set('error', 'Event not found', 'That event is no longer available. Please choose another event.');
    redirect('dashboard.php');
}

$eventEnd = strtotime($event['event_date'] . ' ' . $event['end_time']);
if ($eventEnd !== false && $eventEnd < time()) {
    flash_set('error', 'This event has ended', 'Registration for "' . $event['title'] . '" is now closed.');
    redirect('dashboard.php');
}

$stmt = $conn->prepare(
    'SELECT ticket_code
     FROM event_registrations
     WHERE student_id = ? AND event_id = ?
     LIMIT 1'
);
$stmt->bind_param('ii', $studentId, $eventId);
$stmt->execute();
$result = $stmt->get_result();
$existingRegistration = $result->fetch_assoc();
$result->free();
$stmt->close();

if ($existingRegistration) {
    redirect('ticket.php?code=' . rawurlencode($existingRegistration['ticket_code']));
}

$conflict = find_schedule_conflict($conn, $studentId, $event);
if ($conflict) {
    flash_set(
        'error',
        'That event clashes with your schedule',
        $event['title'] . ' runs ' . format_event_time($event['start_time'], $event['end_time'])
            . ' on ' . format_event_date($event['event_date'], 'D, j M Y')
            . ' and overlaps with ' . $conflict['title']
            . ' (' . format_event_time($conflict['start_time'], $conflict['end_time']) . ').'
            . ' You can only attend one event at a time, so choose the one you want to keep.'
    );
    redirect('dashboard.php');
}

for ($attempt = 0; $attempt < 3; $attempt++) {
    $ticketCode = generate_ticket_code();
    $stmt = $conn->prepare(
        'INSERT INTO event_registrations (student_id, event_id, ticket_code)
         VALUES (?, ?, ?)'
    );
    $stmt->bind_param('iis', $studentId, $eventId, $ticketCode);

    try {
        $stmt->execute();
        $stmt->close();

        redirect('ticket.php?code=' . rawurlencode($ticketCode) . '&new=1');
    } catch (mysqli_sql_exception $exception) {
        $stmt->close();

        if ($exception->getCode() !== 1062) {
            error_log('UniEvent reservation failed: ' . $exception->getMessage());
            flash_set('error', 'We could not reserve your spot', 'Something went wrong on our side. Please try again in a moment.');
            redirect('dashboard.php');
        }

        $stmt = $conn->prepare(
            'SELECT ticket_code
             FROM event_registrations
             WHERE student_id = ? AND event_id = ?
             LIMIT 1'
        );
        $stmt->bind_param('ii', $studentId, $eventId);
        $stmt->execute();
        $result = $stmt->get_result();
        $existingRegistration = $result->fetch_assoc();
        $result->free();
        $stmt->close();

        if ($existingRegistration) {
            redirect('ticket.php?code=' . rawurlencode($existingRegistration['ticket_code']));
        }
    }
}

flash_set('error', 'We could not generate your ticket', 'Please try reserving the event again.');
redirect('dashboard.php');
