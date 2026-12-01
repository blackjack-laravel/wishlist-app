import axios from 'axios';

let cachedUser = undefined;

export async function getUser(force = false) {
    if (cachedUser !== undefined && !force) {
        return cachedUser;
    }

    try {
        const response = await axios.get('/user');
        cachedUser = response.data.user;
    } catch (error) {
        if (error.response?.status === 401) {
            cachedUser = null;
        } else {
            throw error;
        }
    }

    return cachedUser;
}

export async function register(values) {
    const response = await axios.post('/register', values);
    cachedUser = response.data.user;
    return cachedUser;
}

export async function login(values) {
    const response = await axios.post('/login', values);
    cachedUser = response.data.user;
    return cachedUser;
}

export async function logout() {
    await axios.post('/logout');
    cachedUser = null;
}
