import fetchWrapper from "../fetchWrapper";

export default async function getAllEvents() {
    return fetchWrapper("/api/events/", null, "GET");
}
