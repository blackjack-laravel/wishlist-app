import { ref } from 'vue';
import axios from 'axios';

export const currentUser = ref(null);
let sessionChecked = false;

export async function getUser(force = false) {
    if (sessionChecked && !force) {
        return currentUser.value;
    }

    try {
        const response = await axios.get('/user');
        currentUser.value = response.data.user;
    } catch (error) {
        if (error.response?.status === 401) {
            currentUser.value = null;
        } else {
            throw error;
        }
    }

    sessionChecked = true;
    return currentUser.value;
}

export async function register(values) {
    const response = await axios.post('/register', values);
    currentUser.value = response.data.user;
    sessionChecked = true;
    return currentUser.value;
}

export async function login(values) {
    const response = await axios.post('/login', values);
    currentUser.value = response.data.user;
    sessionChecked = true;
    return currentUser.value;
}

export async function logout() {
    await axios.post('/logout');
    currentUser.value = null;
    sessionChecked = true;
}
