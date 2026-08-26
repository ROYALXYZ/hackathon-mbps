export interface User {
    id: number;
    name: string;
    email: string;
    email_verified_at?: string;
}

export type PageProps<
    T extends Record<string, unknown> = Record<string, unknown>,
> = T & {
    auth: {
        user: User;
    };
};

export interface FlashMessage {
    success?: string;
    error?: string;
}

export interface Internship {
    student_name: string;
    nim: string;
    student_email?: string;
    study_program?: string;
    id_magang: string;
    internship_type?: string;
    company_name: string;
    company_address?: string;
    pic_name?: string;
    pic_title?: string;
    start_date?: string;
    end_date?: string;
    semester?: string;
    academic_year?: string;
    fik_status?: string;
    dpl_name?: string;
    dpl_email?: string;
    fik_synced_at?: string;
    workflow_events?: WorkflowEventSummary[];
}

export interface WorkflowEventSummary {
    note?: string;
    occurred_at: string;
    actor_name?: string;
}

export interface CourseOutcomeSummary {
    id: number;
    position: number;
    description: string;
}

export interface Course {
    id: number;
    code: string;
    name: string;
    credits: number;
    outcomes: CourseOutcomeSummary[];
}

export interface ConversionRow {
    course_id: number | string;
    outcome_ids: number[];
    activity: string;
    hours: number | string;
    objective?: string;
}

export interface Proposal {
    status?: ProposalStatus;
    review_note?: string;
    submitted_at?: string;
    document_path?: string;
    document_name?: string;
    cv_path?: string;
    duration_months?: number;
    pic_email?: string;
    pic_phone?: string;
    student_phone?: string;
    reason?: string;
    description?: string;
    skills?: string;
    conversion_rows?: ConversionRow[];
}

export interface ConversionProposalItem {
    course_id: number;
    outcome_ids: number[];
    activity: string;
    objective: string;
    hours: number;
    course?: { code: string; name: string; credits: number };
}

export interface ConversionProposal {
    status?: ProposalStatus;
    review_note?: string;
    items?: ConversionProposalItem[];
}

export interface WorkflowFormSummary {
    status: string;
    data?: Record<string, unknown>;
}

export type ProposalStatus = 'draft' | 'submitted' | 'revision' | 'approved' | 'rejected';

export interface Grade {
    course_code: string;
    course_name: string;
    credits: number;
    cpmk: string[];
    objective: string;
    duration: number;
    partner_score: number | null;
    dpl_score: number | null;
    final_score: number | null;
    letter: string | null;
}

export interface GradeRelease {
    status: string;
    data: { grades: Grade[]; released_at: string };
}
