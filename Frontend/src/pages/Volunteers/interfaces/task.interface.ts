export default interface Task {
    id: number;
    name: string;
    description: string;
    location: string;
    start: string;
    end: string;
    max_participants: number;
    events_id: number;
    created_at: string;
    updated_at: string;
    pivot: {
        user_id: number;
        task_id: number;
    }
}