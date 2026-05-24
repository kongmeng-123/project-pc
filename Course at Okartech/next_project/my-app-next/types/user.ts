export interface User {
  id: number;
  firstName: string;
  lastName: string;
  email: string;
  password?: string; // Optional ສໍາລັບການ Update
}
export interface UserFormData {
 firstName: string;
 lastName: string;
 email: string;
 password?: string;
}
