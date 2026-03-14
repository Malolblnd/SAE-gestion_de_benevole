import uploadProfilePhoto from "./uploadProfilePhoto";

export default async function replaceProfilePhoto(file: File) {
  return uploadProfilePhoto(file);
}
