let salesPaidData = null;

export default {
  set(data) {
    salesPaidData = data;
  },
  get() {
    return salesPaidData;
  },
  clear() {
    salesPaidData = null;
  }
};
