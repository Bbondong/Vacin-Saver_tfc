<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page non trouvée | VacinSaver</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --primary: #3b82f6;
            --primary-dark: #2563eb;
            --secondary: #10b981;
            --danger: #ef4444;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .hero {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(16, 185, 129, 0.1) 100%);
        }
        
        .pulse {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.05);
                opacity: 0.9;
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }
        
        .shake {
            animation: shake 0.5s ease-in-out infinite alternate;
        }
        
        @keyframes shake {
            0% {
                transform: translateX(-2px);
            }
            100% {
                transform: translateX(2px);
            }
        }
        
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
            100% {
                transform: translateY(0px);
            }
        }
    </style>
</head>
<body class="hero">
    <main class="flex-grow flex items-center justify-center p-4">
        <div class="max-w-4xl w-full bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="md:flex">
                <div class="md:w-1/2 p-8 md:p-12 flex flex-col justify-center">
                    <div class="flex items-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-red-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <h1 class="text-3xl font-bold text-gray-800">404 - Page non trouvée</h1>
                    </div>
                    
                    <p class="text-gray-600 mb-6">
                        Oups ! La page que vous recherchez semble avoir disparu ou n'a jamais existé.
                        C'est comme un vaccin qui aurait été mal administré - ça arrive rarement, mais quand ça arrive, il faut réagir !
                    </p>
                    
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded-r">
                        <div class="flex">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2h-1V9z" clip-rule="evenodd" />
                            </svg>
                            <p class="text-blue-700">Essayez une de ces solutions :</p>
                        </div>
                        <ul class="mt-2 ml-6 list-disc text-blue-600">
                            <li>Vérifiez l'URL pour les erreurs de frappe</li>
                            <li>Utilisez notre moteur de recherche ci-dessous</li>
                            <li>Retournez à notre page d'accueil</li>
                        </ul>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row gap-3 mb-8">
                        <a href="./" class="px-6 py-3 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg transition-colors duration-300 text-center">
                            Retour à l'accueil
                        </a>

                    </div>
                    

                </div>
                
                <div class="hidden md:block md:w-1/2 bg-gradient-to-br from-blue-100 to-green-100 relative overflow-hidden">
                    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-center">
                        <div class="relative">
                            <div class="pulse absolute inset-0 bg-blue-200 rounded-full opacity-50"></div>
                            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/ef0b397d-5ca6-457b-b4d3-374e38293616.png" 
                                 alt="Enfant recevant un vaccin avec un professionnel de santé"
                                 onerror="this.onerror=null;this.src='https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/2c97b98b-d357-472f-b857-d7b28e26b0d0.png'" 
                                 class="relative z-10 w-64 h-64 object-contain mx-auto rounded-lg">
                        </div>
                        
                        <div class="mt-12 flex justify-center space-x-8">
                            <div class="floating">
                                <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/633956e3-0540-4aef-aa8e-2782d49a9b95.png" 
                                     alt="Calendrier de vaccination pour enfants" 
                                     class="w-16 h-16 object-contain rounded-lg shadow-md">
                            </div>
                            <div class="floating" style="animation-delay: 0.5s;">
                                <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/54b32300-e101-40b0-94a2-7da0e70b9097.png" 
                                     alt="Bébé nouveau-né avec symbole médical" 
                                     class="w-16 h-16 object-contain rounded-lg shadow-md">
                            </div>
                            <div class="floating" style="animation-delay: 1s;">
                                <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/3e8a29f5-9781-4ffa-9a72-2cd3a4ca9550.png" 
                                     alt="Enfant de 5 ans heureux avec certificat de vaccination" 
                                     class="w-16 h-16 object-contain rounded-lg shadow-md">
                            </div>
                        </div>
                        
                        <div class="mt-8">
                            <p class="text-sm text-gray-600 mb-2">VacinSaver</p>
                            <div class="flex justify-center">
                                <div class="shake inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <span class="text-sm font-medium ml-1">Protégez votre santé avec nos services</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <footer class="py-6 bg-white text-center">
        <div class="container mx-auto px-4">
            <p class="text-gray-600 text-sm">
                © 2025 VacinSaver - Tous droits réservés. 
            </p>
        </div>
    </footer>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animation des éléments
            const elements = document.querySelectorAll('.floating, .pulse, .shake');
            
            // Effet de saisie de recherche
            const searchInput = document.querySelector('input[type="text"]');
            if(searchInput) {
                searchInput.addEventListener('focus', function() {
                    this.parentElement.classList.add('ring-2', 'ring-blue-200');
                });
                
                searchInput.addEventListener('blur', function() {
                    this.parentElement.classList.remove('ring-2', 'ring-blue-200');
                });
            }
            
            // Effet d'ondulation au clic sur les boutons
            const buttons = document.querySelectorAll('a, button');
            buttons.forEach(button => {
                button.addEventListener('click', function(e) {
                    const x = e.clientX - e.target.getBoundingClientRect().left;
                    const y = e.clientY - e.target.getBoundingClientRect().top;
                    
                    const ripple = document.createElement('span');
                    ripple.classList.add('ripple');
                    ripple.style.left = `${x}px`;
                    ripple.style.top = `${y}px`;
                    
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });
            
            // Message aléatoire de prévention santé
            const healthMessages = [
                "Protégez-vous et vos proches avec nos vaccins !",
                "Votre santé est notre priorité absolue.",
                "Mieux vaut prévenir que guérir - pensez à vos vaccins.",
                "Des professionnels de santé à votre écoute."
            ];
            
            const randomMessage = healthMessages[Math.floor(Math.random() * healthMessages.length)];
            const messageElement = document.createElement('div');
            messageElement.className = 'text-center text-sm text-gray-500 mb-4 transition-opacity duration-300';
            messageElement.textContent = randomMessage;
            
            const errorContainer = document.querySelector('.text-gray-600');
            if(errorContainer) {
                errorContainer.parentNode.insertBefore(messageElement, errorContainer.nextSibling);
                
                // Animation du message
                setTimeout(() => {
                    messageElement.style.opacity = '1';
                }, 1000);
            }
        });
    </script>
</body>
</html>
