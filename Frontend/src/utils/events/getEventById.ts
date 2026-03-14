import fetchWrapper from "../fetchWrapper";

export default async function GetEventById(id:number) {
    return fetchWrapper(`/api/events/${id}`, null, "GET");
}
