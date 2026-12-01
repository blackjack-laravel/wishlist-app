import axios from 'axios'

axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest'
axios.defaults.withCredentials = true

const csrfToken = document
    .querySelector('meta[name="csrf-token"]')
    ?.getAttribute('content')

if (csrfToken) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken
}

export async function getUser() {
    try {
        const response = await axios.get('/user')
        return response.data.user
    } catch (error) {
        if (error.response?.status === 401) {
            return null
        }

        throw error
    }
}

export async function register(values) {
    const response = await axios.post('/register', values)
    return response.data.user
}

export async function login(values) {
    const response = await axios.post('/login', values)
    return response.data.user
}

export async function logout() {
    await axios.post('/logout')
}
