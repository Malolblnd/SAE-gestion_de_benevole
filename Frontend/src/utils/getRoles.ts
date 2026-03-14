import fetchWrapper from "./fetchWrapper";

export default async function getRoles() {
    return fetchWrapper("/api/roles", null, "GET");
}
