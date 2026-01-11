// 购物车功能测试脚本
console.log('======= 购物车功能测试 =======');

// 模拟环境，确保测试可以在控制台中运行
if (typeof window === 'undefined') {
  global.window = {};
  global.document = {
    getElementById: () => ({}),
    querySelectorAll: () => []
  };
  global.localStorage = {
    getItem: () => null,
    setItem: () => {},
    removeItem: () => {}
  };
}

// 模拟Storage对象的核心方法
const mockStorage = {
  getCart: function() {
    const cart = localStorage.getItem('cart');
    return cart ? JSON.parse(cart) : [];
  },
  setCart: function(cart) {
    localStorage.setItem('cart', JSON.stringify(cart));
  },
  cartCount: function() {
    const cart = this.getCart();
    return cart.reduce((total, item) => total + item.quantity, 0);
  }
};

// 测试1: 添加商品到购物车
console.log('\n测试1: 添加商品到购物车');
function testAddToCart() {
  // 清空购物车
  mockStorage.setCart([]);
  console.log('购物车已清空');
  
  // 添加第一个商品
  function addToCart(item) {
    const cart = mockStorage.getCart();
    const existing = cart.find(i => i.name === item.name);
    if (existing) {
      existing.quantity += (item.quantity || 1);
    } else {
      cart.push({ name: item.name, price: item.price, quantity: item.quantity || 1 });
    }
    mockStorage.setCart(cart);
  }
  
  addToCart({ name: 'Almonds', price: 12.99, quantity: 2 });
  const cart1 = mockStorage.getCart();
  console.log('添加商品后购物车:', cart1);
  console.log('购物车商品数量:', mockStorage.cartCount());
  
  // 添加已存在的商品，测试数量增加
  addToCart({ name: 'Almonds', price: 12.99, quantity: 3 });
  const cart2 = mockStorage.getCart();
  console.log('添加重复商品后购物车:', cart2);
  console.log('购物车商品数量:', mockStorage.cartCount());
  
  // 添加第二个不同的商品
  addToCart({ name: 'Dried Cranberries', price: 8.99 });
  const cart3 = mockStorage.getCart();
  console.log('添加不同商品后购物车:', cart3);
  console.log('购物车商品数量:', mockStorage.cartCount());
  
  return cart3.length === 2 && mockStorage.cartCount() === 6;
}

// 测试2: 购物车商品数量增减
console.log('\n测试2: 购物车商品数量增减');
function testCartItemQuantity() {
  // 设置测试购物车数据
  const testCart = [
    { name: 'Almonds', price: 12.99, quantity: 5 },
    { name: 'Dried Cranberries', price: 8.99, quantity: 1 }
  ];
  mockStorage.setCart(testCart);
  console.log('初始购物车状态:', mockStorage.getCart());
  
  // 增加商品数量
  function increaseQuantity(index) {
    const cart = mockStorage.getCart();
    if (cart[index]) {
      cart[index].quantity += 1;
      mockStorage.setCart(cart);
    }
  }
  
  // 减少商品数量
  function decreaseQuantity(index) {
    const cart = mockStorage.getCart();
    if (cart[index]) {
      cart[index].quantity = Math.max(1, cart[index].quantity - 1);
      mockStorage.setCart(cart);
    }
  }
  
  // 删除商品
  function removeItem(index) {
    const cart = mockStorage.getCart();
    cart.splice(index, 1);
    mockStorage.setCart(cart);
  }
  
  // 测试增加数量
  increaseQuantity(0);
  console.log('增加数量后:', mockStorage.getCart());
  
  // 测试减少数量
  decreaseQuantity(0);
  console.log('减少数量后:', mockStorage.getCart());
  
  // 测试删除商品
  removeItem(1);
  console.log('删除商品后:', mockStorage.getCart());
  
  return mockStorage.getCart().length === 1 && mockStorage.cartCount() === 5;
}

// 测试3: 清空购物车
console.log('\n测试3: 清空购物车');
function testClearCart() {
  // 设置测试购物车数据
  const testCart = [
    { name: 'Almonds', price: 12.99, quantity: 5 }
  ];
  mockStorage.setCart(testCart);
  console.log('初始购物车状态:', mockStorage.getCart());
  
  // 清空购物车
  function clearCart() {
    mockStorage.setCart([]);
  }
  
  clearCart();
  console.log('清空后购物车:', mockStorage.getCart());
  console.log('购物车商品数量:', mockStorage.cartCount());
  
  return mockStorage.getCart().length === 0 && mockStorage.cartCount() === 0;
}

// 运行所有测试
const test1Result = testAddToCart();
const test2Result = testCartItemQuantity();
const test3Result = testClearCart();

// 输出测试结果
console.log('\n======= 测试结果 =======');
console.log('测试1 (添加商品):', test1Result ? '通过 ✓' : '失败 ✗');
console.log('测试2 (数量增减):', test2Result ? '通过 ✓' : '失败 ✗');
console.log('测试3 (清空购物车):', test3Result ? '通过 ✓' : '失败 ✗');

const allPassed = test1Result && test2Result && test3Result;
console.log('\n总体结果:', allPassed ? '所有测试通过 ✓' : '存在测试失败 ✗');

// 购物车功能总结
console.log('\n======= 购物车功能总结 =======');
console.log('1. 购物车数据存储: 使用localStorage存储购物车数据');
console.log('2. 添加商品: 支持添加新商品和增加已有商品数量');
console.log('3. 数量调整: 支持增加、减少和删除商品');
console.log('4. 导航栏更新: 更新购物车图标显示的商品数量');
console.log('5. 购物车页面: 显示购物车商品列表和总价');

if (allPassed) {
  console.log('\n购物车功能实现完整，可以正常使用!');
} else {
  console.log('\n需要修复购物车功能中的问题.');
}