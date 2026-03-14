import fetchWrapper from "../fetchWrapper";

export default async function GetEventById(id) {
    return fetchWrapper(`/api/events/${id}`, null, "GET");
}
