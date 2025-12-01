<script>
    console.log('script.blade.php loaded successfully');

    try {
        // DOM elements
        const chatContainer = document.getElementById('chat-messages');
        const userInput = document.getElementById('user-input');
        const sendButton = document.getElementById('send-button');
        const typingIndicator = document.getElementById('typing-indicator');
        const newChatButton = document.getElementById('new-chat-button');
        const debugMessage = document.getElementById('debug-message');

        // Verify DOM elements
        if (!chatContainer || !userInput || !sendButton || !typingIndicator || !newChatButton) {
            console.error('DOM elements missing:', {
                chatContainer,
                userInput,
                sendButton,
                typingIndicator,
                newChatButton
            });
            if (debugMessage) debugMessage.style.display = 'block';
            throw new Error('Required DOM elements not found');
        }

        // Verify data.js loaded
        console.log('botResponses:', typeof botResponses);
        console.log('phonePricingData:', typeof phonePricingData);
        if (!botResponses || !phonePricingData) {
            console.error('Data from data.js not loaded');
            if (debugMessage) debugMessage.style.display = 'block';
            throw new Error('Data dependencies missing');
        }

        // Helper function to check if any keyword from a list is present in the message
        function containsKeyword(message, keywords) {
            const lowerCaseMessage = message.toLowerCase().trim();
            console.log(`Checking keywords for: ${lowerCaseMessage}`);
            return keywords.some(keyword => {
                const regex = new RegExp(`\\b${keyword.toLowerCase().replace(/[-]/g, '\\s*')}\\b`, 'i');
                const match = regex.test(lowerCaseMessage);
                console.log(`Keyword: ${keyword}, Match: ${match}`);
                return match;
            });
        }

        // Helper function for regex-based lock solution matching
        function matchLockSolution(message) {
            const lowerCaseMessage = message.toLowerCase();
            const lockPatterns = {
                "v-trust": /\b(v-?trust|lock\s*vivo|vivo\s*lock|lock\s*simu\s*vivo)\b/i,
                "pay trigger": /\b(pay\s*trigger|lock\s*(tecno|infinix|itel|phillips)|(tecno|infinix|itel|phillips)\s*lock)\b/i,
                "o-guard": /\b(o-?guard|lock\s*oppo|oppo\s*lock|lock\s*simu\s*oppo)\b/i,
                "trustonic": /\b(trustonic|lock\s*samsung|samsung\s*lock|lock\s*simu\s*samsung)\b/i,
                "think adams": /\b(think\s*adams|lock\s*(realme|honor|zte|hisense)|(realme|honor|zte|hisense)\s*lock)\b/i
            };

            for (const [lockType, pattern] of Object.entries(lockPatterns)) {
                if (pattern.test(lowerCaseMessage)) {
                    const match = pattern.exec(lowerCaseMessage);
                    const brand = match[1]?.includes('lock') ? match[2] || match[3] : null;
                    console.log(`Lock solution matched: ${lockType}, Brand: ${brand}`);
                    return {
                        lockType,
                        brand
                    };
                }
            }
            return null;
        }

        // Helper function for brand-specific pricing (without lock keywords)
        function matchBrandForPricing(message) {
            const lowerCaseMessage = message.toLowerCase();
            if (lowerCaseMessage.includes('lock')) return null;
            const brands = ["oppo", "vivo", "samsung", "infinix", "tecno", "realme", "honor", "hisense", "zte", "itel",
                "phillips"
            ];
            const brand = brands.find(b => lowerCaseMessage.includes(b));
            console.log(`Brand for pricing: ${brand}`);
            return brand || null;
        }

        // Adjust textarea height dynamically
        function adjustTextareaHeight() {
            userInput.style.height = 'auto';
            userInput.style.height = `${Math.min(userInput.scrollHeight, 128)}px`;
            console.log('Textarea height adjusted');
        }

        // Initialize textarea height and adjust on input
        userInput.addEventListener('input', () => {
            console.log('Input event triggered');
            adjustTextareaHeight();
            sendButton.classList.toggle('active', userInput.value.trim().length > 0);
        });

        // Handle Enter key to send message
        userInput.addEventListener('keypress', (event) => {
            console.log(`Keypress: ${event.key}`);
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();
                if (userInput.value.trim()) {
                    console.log('Sending via Enter key');
                    sendButton.click();
                }
            }
        });

        // Adjust height on page load
        adjustTextareaHeight();

        // Create a table for price data
        function createPriceTable(data) {
            console.log('Creating price table with data:', data);
            const table = document.createElement('table');
            table.classList.add('price-table');
            const thead = document.createElement('thead');
            thead.innerHTML = `
            <tr>
                <th scope="col">Modeli</th>
                <th scope="col">Bei ya Kuuzia</th>
                <th scope="col">Kianzio</th>
                <th scope="col">Siku</th>
                <th scope="col">Wiki</th>
                <th scope="col">Mwezi</th>
                <th scope="col">Lock Solution</th>
            </tr>
        `;
            const tbody = document.createElement('tbody');
            data.forEach(item => {
                const row = document.createElement('tr');
                row.innerHTML = `
                <td>${item.model.toUpperCase()}</td>
                <td>TZS ${item.bei.toLocaleString()}</td>
                <td>TZS ${item.kianzio.toLocaleString()}</td>
                <td>TZS ${item.siku.toLocaleString()}</td>
                <td>TZS ${item.wiki.toLocaleString()}</td>
                <td>TZS ${item.mwezi.toLocaleString()}</td>
                <td>${item.lock_solution}</td>
            `;
                tbody.appendChild(row);
            });
            table.appendChild(thead);
            table.appendChild(tbody);
            const container = document.createElement('div');
            container.classList.add('price-table-container');
            container.appendChild(table);
            return container;
        }

        // Add message to chat container
        function addMessage(content, isUser = false) {
            console.log('Adding message, isUser:', isUser, 'Content:', content);
            const messageDiv = document.createElement('div');
            messageDiv.classList.add('message', isUser ? 'user-message' : 'bot-message');
            const contentDiv = document.createElement('div');
            contentDiv.classList.add('message-content');
            if (isUser || typeof content === 'string') {
                contentDiv.textContent = content;
            } else {
                contentDiv.appendChild(content);
            }
            if (!isUser) {
                const profileDiv = document.createElement('div');
                profileDiv.classList.add('profile-circle');
                profileDiv.innerHTML = `<img src="../../assets/img/logo.png" alt="Logo">`;
                messageDiv.appendChild(profileDiv);
            }
            messageDiv.appendChild(contentDiv);
            chatContainer.appendChild(messageDiv);
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }

        // Handle new chat button
        newChatButton.addEventListener('click', () => {
            console.log('New chat button clicked');
            chatContainer.innerHTML = '';
            addMessage(botResponses["utter_greet"], false);
            userInput.value = '';
            adjustTextareaHeight();
            sendButton.classList.remove('active');
        });

        // Type message with animation
        async function typeMessage(text) {
            console.log('Typing message:', text);
            typingIndicator.style.display = 'block';
            typingIndicator.textContent = '';
            const words = text.split(' ');
            for (let i = 0; i < words.length; i++) {
                typingIndicator.textContent += (i > 0 ? ' ' : '') + words[i];
                chatContainer.scrollTop = chatContainer.scrollHeight;
                await new Promise(resolve => setTimeout(resolve, 50));
            }
            typingIndicator.style.display = 'none';
            addMessage(text, false);
        }

        // Process user message
        async function processUserMessage(message) {
            const lowerCaseMessage = message.toLowerCase().trim();
            console.log(`Processing message: ${lowerCaseMessage}`);
            if (!lowerCaseMessage) {
                console.log('Empty message received');
                await typeMessage("Tafadhali andika ujumbe wako.");
                return;
            }

            try {
                // Intent: greet
                if (containsKeyword(lowerCaseMessage, greetings)) {
                    console.log('Intent: greet');
                    await typeMessage(botResponses["utter_greet"]);
                    return;
                }

                // Intent: thank_you
                if (containsKeyword(lowerCaseMessage, thankYouKeywords)) {
                    console.log('Intent: thank_you');
                    await typeMessage(botResponses["utter_thank_you"]);
                    return;
                }

                // Intent: ask_bot_identity
                if (containsKeyword(lowerCaseMessage, botIdentityKeywords)) {
                    console.log('Intent: ask_bot_identity');
                    await typeMessage(botResponses["utter_ask_bot_identity"]);
                    return;
                }

                // Intent: marking_process
                if (containsKeyword(lowerCaseMessage, markingProcessKeywords)) {
                    console.log('Intent: marking_process');
                    await typeMessage(botResponses["utter_marking_process"]);
                    return;
                }

                // Intent: record_transactions
                if (containsKeyword(lowerCaseMessage, recordTransaction)) {
                    console.log('Intent: record_transactions');
                    await typeMessage(botResponses["utter_record_transactions"]);
                    return;
                }

                // Intent: report_and_messaging
                if (containsKeyword(lowerCaseMessage, reportAndMessaging)) {
                    console.log('Intent: report_and_messaging');
                    await typeMessage(botResponses["utter_report_and_messaging"]);
                    return;
                }

                // Intent: access_and_manage_exams
                if (containsKeyword(lowerCaseMessage, examinationAccessAndManagement)) {
                    console.log('Intent: access_and_manage_exams');
                    await typeMessage(botResponses["utter_access_and_manage_exams"]);
                    return;
                }


                // THis should at the end as fallback
                if (userInput) {
                    console.log('Intent: fallback');
                    await typeMessage(botResponses["utter_fallback"]);
                }


            } catch (error) {
                console.error('Error in processUserMessage:', error);
                await typeMessage("Sorry, asomething went wrong. try gain.");
            }
        }

        // Send button click handler
        sendButton.addEventListener('click', async () => {
            console.log('Send button clicked, message:', userInput.value);
            const message = userInput.value.trim();
            if (message) {
                addMessage(message, true);
                userInput.value = '';
                adjustTextareaHeight();
                sendButton.classList.remove('active');
                await processUserMessage(message);
            } else {
                console.log('No message to send');
                addMessage("Please write the text to be assisted with.", false);
            }
        });

        // Initialize chat with greeting
        console.log('Initializing chat with greeting');
        addMessage(botResponses["utter_greet"], false);
    } catch (error) {
        console.error('Error initializing script.js:', error);
        const debugMessage = document.getElementById('debug-message');
        if (debugMessage) debugMessage.style.display = 'block';
    }
</script>
