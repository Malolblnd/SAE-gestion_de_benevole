import fetchWrapper from "../fetchWrapper";

export default async function getUserById(id) {
    return fetchWrapper(`/api/users/${id}`);
}
