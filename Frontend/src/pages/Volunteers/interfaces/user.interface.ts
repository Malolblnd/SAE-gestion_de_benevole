import Task from "./task.interface";

export default interface User {
    id: number;
    name: string;
    lastname: string;
    email: string;
    role: string;
    isAdmin: boolean;
    phone: string | null;
    created_at: string;
    updated_at: string;
    verified_at: string | null;
    validate: number;
    profile_photo_path?: string | null;
    tasks: Task[];
}