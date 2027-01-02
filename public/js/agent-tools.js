function registerQuantumAgentTools() {
    const ctx = typeof navigator !== 'undefined' ? navigator.modelContext : null;
    if (!ctx || typeof ctx.registerTool !== 'function') {
        return;
    }

    ctx.registerTool({
        name: 'get_quantum_forge_summary',
        description:
            'Ringkasan layanan Quantum Forge (software house Makassar): web, mobile, kontak, dan URL halaman utama.',
        inputSchema: {
            type: 'object',
            properties: {},
            additionalProperties: false,
        },
        async execute() {
            return {
                content: [
                    {
                        type: 'text',
                        text: JSON.stringify(
                            {
                                name: 'Quantum Forge',
                                url: window.location.origin,
                                email: 'support@quantumitco.com',
                                phone: '+62 851 636 19 381',
                                services: [
                                    'Web Development',
                                    'Mobile apps',
                                    'UI/UX',
                                    'IT consulting',
                                    'Digital marketing',
                                ],
                                llms_txt: `${window.location.origin}/llms.txt`,
                            },
                            null,
                            2,
                        ),
                    },
                ],
            };
        },
    });

    ctx.registerTool({
        name: 'open_contact_channel',
        description: 'Membuka halaman kontak Quantum Forge untuk pertanyaan proyek.',
        inputSchema: {
            type: 'object',
            properties: {
                topic: {
                    type: 'string',
                    description: 'Topik singkat (opsional), misalnya web atau mobile.',
                },
            },
            additionalProperties: false,
        },
        async execute() {
            const target = `${window.location.origin}/contact`;
            if (typeof window !== 'undefined') {
                window.location.assign(target);
            }
            return {
                content: [{ type: 'text', text: `Navigating to ${target}` }],
            };
        },
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', registerQuantumAgentTools);
} else {
    registerQuantumAgentTools();
}