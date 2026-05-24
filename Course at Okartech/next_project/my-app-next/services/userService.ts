import { User, UserFormData } from "@/types/user";
import { apiClient } from "./apiClient";

export const userService = {
  getAll: (): Promise<User[]> => apiClient("/users"),

  create: (data: UserFormData): Promise<User> =>
    apiClient("/users", { method: "POST", body: JSON.stringify(data) }),

    update: (id: number, data: UserFormData): Promise<User> =>
      apiClient(`/users/${id}`, { method: "PUT", body: JSON.stringify(data) }),

    delete: (id: number): Promise<void> =>
    apiClient(`/users/${id}`, { method: "DELETE" }),
};