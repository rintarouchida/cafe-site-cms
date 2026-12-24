export type PickerMedia = {
    id: number;
    thumb_url: string;
    alt: string | null;
};

export type PostVisibility = 'draft' | 'scheduled' | 'published';

export type PostSummary = {
    id: number;
    title: string;
    slug: string;
    visibility: PostVisibility;
    published_at: string | null;
};

export type Paginated<T> = {
    data: T[];
    current_page: number;
    last_page: number;
    prev_page_url: string | null;
    next_page_url: string | null;
};
