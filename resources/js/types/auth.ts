export type User = {
    id: number;
    name: string;
    email: string;
    role: 'admin' | 'staff';
};

export type Auth = {
    user: User;
    can: {
        manageShop: boolean;
        manageUsers: boolean;
    };
};
