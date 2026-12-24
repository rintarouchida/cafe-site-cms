export type ShopSetting = {
    name: string;
    introduction: string | null;
    address: string;
    phone: string;
    notification_email: string;
};

export type BusinessHour = {
    weekday: number;
    open_time: string | null;
    close_time: string | null;
    is_closed: boolean;
};

export type SpecialClosure = {
    id: number;
    date: string;
    reason: string | null;
};
