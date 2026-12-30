
<style>.styled-button {
    /* Base styles */
    background-color: #4CAF50; /* Green */
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
  
    /* Hover effects */
    &:hover {
      background-color: #3e8e41; /* Darker green */
    }
  
    /* Focus effects (optional) */
    &:focus {
      outline: none; /* Remove default outline */
      box-shadow: 0 0 5px rgba(0, 0, 0, 0.2); /* Add a light shadow on focus */
    }
  }
  </style>

<button {{ $attributes->merge(['type' => 'submit', 'class' => 'styled-button']) }}>
    {{ $slot }}
  </button>
  
