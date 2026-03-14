import fetchWrapper from "../fetchWrapper";

export default async function getUserToValidate() {
    return fetchWrapper("/api/users/invalid");
}
