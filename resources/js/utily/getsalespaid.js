let getSalesPaid = null;

export default {
  set(data) {
    getSalesPaid = data;
  },
  get() {
    return getSalesPaid;
  },
  clear() {
    getSalesPaid = null;
  }
};
