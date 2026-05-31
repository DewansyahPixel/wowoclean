const API_URL = "http://127.0.0.1:8000/api/v1";

async function login() {

    try {

        const response = await axios.post(
            `${API_URL}/login`,
            {
                email: document.getElementById('email').value,
                password: document.getElementById('password').value
            }
        );

        localStorage.setItem(
            'token',
            response.data.access_token
        );

        alert('Login Berhasil');

    } catch (error) {

        alert('Login Gagal');

        console.log(error);
    }
}

async function getContainers() {

    const token = localStorage.getItem('token');

    try {

        const response = await axios.get(
            `${API_URL}/containers`,
            {
                headers: {
                    Authorization: `Bearer ${token}`
                }
            }
        );

        document.getElementById('result').textContent =
            JSON.stringify(response.data, null, 2);

    } catch (error) {

        console.log(error);

        alert('Gagal mengambil data');
    }
}