const API_URL = import.meta.env.VITE_API_URL || "";

type RequestOptions = RequestInit & {
  signal?: AbortSignal;
};

type ApiResponse<T> = {
  data: T;
  message?: string;
};

class ApiError<T = unknown> extends Error {
  current?: T;
  status: number;

  constructor(message: string, status: number, current?: T) {
    super(message);
    this.name = "ApiError";
    this.status = status;
    this.current = current;
  }
}

export async function request<T>(
  url: string,
  { signal, ...options }: RequestOptions = {},
): Promise<T> {
  const timeout = AbortSignal.timeout(10_000);

  const response = await fetch(`${API_URL}${url}`, {
    ...options,
    signal: signal ? AbortSignal.any([signal, timeout]) : timeout,
    headers: {
      Accept: "application/json",
      "Content-Type": "application/json",
      ...options.headers,
    },
  });

  const body = (await response
    .json()
    .catch(() => null)) as ApiResponse<T> | null;

  if (!response.ok || !body) {
    throw new ApiError(
      body?.message || `Request failed (HTTP ${response.status}).`,
      response.status,
      body?.data,
    );
  }

  return body.data;
}
