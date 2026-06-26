body {
    font-family: Arial, sans-serif;
    background: #f2f4f7;
    margin: 0;
    padding: 0;
}

.contenedor {
    width: 90%;
    max-width: 1000px;
    margin: 40px auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 0 12px rgba(0,0,0,0.1);
}

h1 {
    text-align: center;
    color: #263238;
}

h2 {
    color: #37474f;
}

.formulario {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 10px;
    margin-bottom: 25px;
}

.formulario h2 {
    grid-column: 1 / -1;
}

input {
    padding: 10px;
    border: 1px solid #b0bec5;
    border-radius: 6px;
}

button {
    background: #1565c0;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    padding: 10px;
}

button:hover {
    background: #0d47a1;
}

.buscador {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
}

.buscador input {
    flex: 1;
}

.buscador a {
    background: #607d8b;
    color: white;
    padding: 10px 14px;
    text-decoration: none;
    border-radius: 6px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #263238;
    color: white;
    padding: 12px;
}

td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}

tr:hover {
    background: #f1f1f1;
}

.btn-eliminar {
    background: #c62828;
    color: white;
    padding: 7px 10px;
    text-decoration: none;
    border-radius: 5px;
}

.btn-eliminar:hover {
    background: #8e0000;
}

@media (max-width: 800px) {
    .formulario {
        grid-template-columns: 1fr;
    }

    .buscador {
        flex-direction: column;
    }
}