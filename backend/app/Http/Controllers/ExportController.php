<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ExportController extends Controller
{
	public function exportIcs($userId)
	{
		$tasks = DB::table('task_user')
			->join('tasks', 'task_user.task_id', '=', 'tasks.id')
			->leftJoin('events', 'tasks.events_id', '=', 'events.id')
			->where('task_user.user_id', $userId)
			->select('tasks.*', 'events.name as event_name', 'events.description as event_description')
			->get();

		
		$lines = [
			'BEGIN:VCALENDAR',
			'VERSION:2.0',
			'PRODID:-//VotreApp//FR',
		];
		$now = Carbon::now()->utc()->format('Ymd\THis\Z');
		foreach ($tasks as $task) {
			$uid = uniqid($task->id . '-');
			$dtstart = Carbon::parse($task->start)->utc()->format('Ymd\THis\Z');
			$dtend = Carbon::parse($task->end)->utc()->format('Ymd\THis\Z');

			$summary = $this->escapeText($task->name);
			$description = $this->escapeText(trim(($task->description ?? '') . ($task->event_name ? "\\nÉvénement: {$task->event_name}" : '')));
			$location = $this->escapeText($task->location ?? '');

			$lines[] = 'BEGIN:VEVENT';
			$lines[] = 'UID:' . $uid;
			$lines[] = 'DTSTAMP:' . $now;
			$lines[] = 'DTSTART:' . $dtstart;
			$lines[] = 'DTEND:' . $dtend;
			$lines[] = 'SUMMARY:' . $summary;
			$lines[] = 'DESCRIPTION:' . $description;
			$lines[] = 'LOCATION:' . $location;
			$lines[] = 'END:VEVENT';
		}

		$lines[] = 'END:VCALENDAR';

		$content = implode("\r\n", $lines) . "\r\n";
		$filename = 'agenda_user_' . $userId . '.ics';

		return response($content, 200, [
			'Content-Type' => 'text/calendar; charset=utf-8',
			'Content-Disposition' => 'attachment; filename="' . $filename . '"',
		]);
	}	
	protected function escapeText($text)
	{
		$text = (string) $text;
		$text = str_replace(["\\", "\r\n", "\n", "\r", ";", ","], ["\\\\", "\\n", "\\n", "\\n", "\\;", "\\,"], $text);
		return $text;
	}
}