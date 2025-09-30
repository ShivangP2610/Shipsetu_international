let orderData = null;

export default {
  set(data) {
    orderData = data;
  },
  get() {
    return orderData;
  },
  clear() {
    orderData = null;
  }
};
