export function sendGift(data){
    return window.axios.post(`gift/send`, data).then((response) => {
        return response.data.data
    }) 
}