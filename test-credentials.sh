#!/bin/bash

echo "🧪 Testing Library Management API Credentials"
echo "=============================================="
echo ""

BASE_URL="http://localhost:8000/api"

echo "📋 Testing Admin Login..."
ADMIN_RESPONSE=$(curl -s -X POST $BASE_URL/login \
  -H "Content-Type: application/json" \
  -d '{"email": "admin@library.com", "password": "password"}')

if echo "$ADMIN_RESPONSE" | grep -q "token"; then
    echo "✅ Admin login successful!"
    ADMIN_TOKEN=$(echo "$ADMIN_RESPONSE" | grep -o '"token":"[^"]*"' | cut -d'"' -f4)
    echo "   Token: ${ADMIN_TOKEN:0:20}..."
else
    echo "❌ Admin login failed!"
    echo "   Response: $ADMIN_RESPONSE"
fi

echo ""
echo "👤 Testing Regular User Login..."
USER_RESPONSE=$(curl -s -X POST $BASE_URL/login \
  -H "Content-Type: application/json" \
  -d '{"email": "user@library.com", "password": "password"}')

if echo "$USER_RESPONSE" | grep -q "token"; then
    echo "✅ Regular user login successful!"
    USER_TOKEN=$(echo "$USER_RESPONSE" | grep -o '"token":"[^"]*"' | cut -d'"' -f4)
    echo "   Token: ${USER_TOKEN:0:20}..."
else
    echo "❌ Regular user login failed!"
    echo "   Response: $USER_RESPONSE"
fi

echo ""
echo "📚 Testing Books API..."
BOOKS_RESPONSE=$(curl -s -X GET $BASE_URL/books)

if echo "$BOOKS_RESPONSE" | grep -q "data"; then
    BOOK_COUNT=$(echo "$BOOKS_RESPONSE" | grep -o '"total":[0-9]*' | cut -d':' -f2)
    echo "✅ Books API working! Found $BOOK_COUNT books"
else
    echo "❌ Books API failed!"
fi

echo ""
echo "🎯 Summary:"
echo "   📧 Admin Email: admin@library.com"
echo "   🔑 Admin Password: password"
echo "   📧 User Email: user@library.com"  
echo "   🔑 User Password: password"
echo ""
echo "🌐 API Documentation: http://localhost:8000/api/documentation"