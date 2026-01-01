const getAxios = async (route) => {
  let csrf = document.querySelector('meta[name="csrf-token"]').content;
  const response = await axios.get(`${route}`, {
    headers: {
      "x-csrf-token": csrf,
    },
  });
  return response;
};
const postAxios = async (route, data) => {
  let csrf = document.querySelector('meta[name="csrf-token"]').content;
  const response = await axios.post(`${route}`, data, {
    headers: {
      "x-csrf-token": csrf,
    },
  });
  return response;
};
const putAxios = async (route, data) => {
  let csrf = document.querySelector('meta[name="csrf-token"]').content;
  const response = await axios.put(`${route}`, data, {
    headers: {
      "x-csrf-token": csrf,
    },
  });
  return response;
};
const deleteAxios = async (route) => {
  let csrf = document.querySelector('meta[name="csrf-token"]').content;
  const response = await axios.delete(`${route}`, {
    headers: {
      "x-csrf-token": csrf,
    },
  });
  return response;
};
