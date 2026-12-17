export type ApplicationStatus = "new" | "shortlisted" | "declined";

export interface Position {
  id: number;
  title: string;
}

export interface Application {
  id: number;
  applicant_name: string;
  status: ApplicationStatus;
  position: {
    id: number;
    title: string;
  };
}

export interface QueueProps {
  positionId: number;
  filter?: ApplicationStatus | "";
}
