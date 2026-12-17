import { request } from "../api/api";
import type { Application, Position } from "../types/application";

export const getPositions = (signal?: AbortSignal) =>
  request<Position[]>("/api/positions", { signal });

export const getApplications = (
  positionId: number,
  status?: string,
  signal?: AbortSignal,
) =>
  request<Application[]>(
    `/api/positions/${positionId}/applications${status ? `?status=${encodeURIComponent(status)}` : ""}`,
    { signal },
  );

export const updateStatus = (id: number, status: string) =>
  request<Application>(`/api/applications/${id}/status`, {
    method: "PATCH",
    body: JSON.stringify({ status }),
  });
