import fetchWrapper from "../fetchWrapper";

export default async function getAllUser() {
    return fetchWrapper("/api/users");
}
