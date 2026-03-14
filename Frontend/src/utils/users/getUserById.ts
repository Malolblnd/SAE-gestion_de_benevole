import fetchWrapper from "../fetchWrapper";

export default async function getUserById(id:number) {
    return fetchWrapper(`/api/users/${id}`);
}
