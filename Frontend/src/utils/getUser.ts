import fetchWrapper from "./fetchWrapper";

export default async function getUser() {
    return fetchWrapper("/api/users/me", null, "GET");
}