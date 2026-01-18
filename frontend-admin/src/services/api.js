import axios from "axios";

const api = axios.create({
  baseURL: "http://localhost:3000", // ajusta a tu backend
});

export default api;
