const endpoint = '/adherents/list'
async function getAdherentsList(endpoint) {
  const response = await fetch(endpoint, {
    method: 'GET',
    headers: {
      'Content-Type': 'application/json'
    }
  });

  const result = await response.json();
  console.log(result.data);
  return result.data;
}
