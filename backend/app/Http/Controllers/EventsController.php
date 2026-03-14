<?php

namespace App\Http\Controllers;

use App\Events\EventParticipationCancelled;
use App\Models\Events;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;


class EventsController extends Controller
{
    public function create(Request $request): JsonResponse
    {


        if (Gate::denies('create', Events::class)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        try {

            Events::create([
                "name" => $request['name'],
                "description" => $request['description'],
                "start" => $request['start'],
                "end" => $request['end'],
            ]);

            return response()->json(['message' => 'Event created']);

        } catch (\Exception $e) {
            Log::info($e->getMessage());
            return response()->json(['message' => "Server error"], 500);
        }

    }

    public function update(Request $request, int $id): JsonResponse {

        if (Gate::denies('update', Events::class)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        try {

            $event = Events::find($id);

            $event->name = $request['name'];
            $event->description = $request['description'];
            $event->start = $request['start'];
            $event->end = $request['end'];
            $event->save();

            return response()->json(["message" => "Event updated"]);

        } catch (\Exception $e) {
            Log::info($e->getMessage());
            return response()->json(['message' => "Server error"], 500);
        }
    }

    public function getEvents(Request $request): JsonResponse {

        try {

            $events = Events::with('tasks')->get();

            return response()->json(['data' => $events]);

        } catch (\Exception $e) {
            Log::info($e->getMessage());
            return response()->json(['message' => "Server error"], 500);
        }
    }


    public function delete(Request $request, int $id): JsonResponse {

        if (Gate::denies('delete', Events::class)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        try {
            $event = Events::with('tasks.users')->find($id);

            if (!$event) {
                return response()->json(['message' => 'Event not found'], 404);
            }

            $participants = $event->tasks->flatMap(function ($task) {
                return $task->users;
            })->unique('id');

            foreach ($participants as $user) {
                broadcast(new EventParticipationCancelled(
                    $user->id,
                    $event
                ));
            }

            $event->delete();

            return response()->json(["message" => "Event deleted and participants notified"]);

        } catch (\Exception $e) {
            Log::error("Event delete error: " . $e->getMessage());
            return response()->json(['message' => "Server error"], 500);
        }
    }

    public function getEvent(Request $request, int $id): JsonResponse {

        try {

            $event = Events::find($id);
            return response()->json([
                "id" => $event->id,
                "name" => $event->name,
                "description" => $event->description,
                "start" => $event->start,
                "end" => $event->end,
                "created_at" => $event->created_at,
                "updated_at" => $event->updated_at,
                "tasks" => $event->tasks,
            ]);
        } catch (\Exception $e) {
            Log::info($e->getMessage());
            return response()->json(['message' => "Server error"], 500);
        }
    }

    public function isUserAssigned(Request $request, int $id): JsonResponse
    {
        try {
            $task = Task::findOrFail($id);

            $isAssigned = $task->users()
                ->where('users.id', $request->user()->id)
                ->exists();

            return response()->json([
                'assigned' => $isAssigned
            ], 200);

        } catch (\Exception $e) {
            Log::error($e->getMessage());

            return response()->json([
                'message' => 'Server error'
            ], 500);
        }
    }
}
