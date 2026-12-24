export type ContactStatus = 'new' | 'in_progress' | 'done';

export type ContactSummary = {
    id: number;
    name: string;
    status: ContactStatus;
    status_label: string;
    created_at: string;
    notified: boolean;
    auto_replied: boolean;
};

export type ContactStatusOption = { value: ContactStatus; label: string };
