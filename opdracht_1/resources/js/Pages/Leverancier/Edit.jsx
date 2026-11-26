import React, { useEffect, useState } from 'react';
import { Head, Link, router, useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';

export default function Edit({
    auth,
    leverancier,
    successMessage,
    errorMessage,
}) {
    const [secondsLeft, setSecondsLeft] = useState(3);

    const { data, setData, post, processing, errors } = useForm({
        naam: leverancier.naam || '',
        contactpersoon: leverancier.contactpersoon || '',
        leveranciernummer: leverancier.leveranciernummer || '',
        mobiel: leverancier.mobiel || '',
        straat: leverancier.straat || '',
        huisnummer: leverancier.huisnummer || '',
        postcode: leverancier.postcode || '',
        stad: leverancier.stad || '',
    });

    // Scenario 01 & Scenario 02: Na het tonen van de succes- of foutmelding
    // na 3 seconden automatisch doorsturen naar de pagina Leverancier Details (Wireframe-03)
    useEffect(() => {
        if (successMessage || errorMessage) {
            setSecondsLeft(3);

            const interval = setInterval(() => {
                setSecondsLeft((prev) => (prev > 1 ? prev - 1 : 0));
            }, 1000);

            const timer = setTimeout(() => {
                router.visit(`/wijzigen-leveranciers/${leverancier.id}`);
            }, 3000);

            return () => {
                clearInterval(interval);
                clearTimeout(timer);
            };
        }
    }, [successMessage, errorMessage, leverancier.id]);

    const handleSubmit = (e) => {
        e.preventDefault();
        post(`/wijzigen-leveranciers/${leverancier.id}/wijzig`);
    };

    const fields = [
        { name: 'naam', label: 'Naam:', type: 'text' },
        { name: 'contactpersoon', label: 'Contactpersoon:', type: 'text' },
        { name: 'leveranciernummer', label: 'Leveranciernummer:', type: 'text' },
        { name: 'mobiel', label: 'Mobiel:', type: 'text' },
        { name: 'straat', label: 'Straatnaam:', type: 'text' },
        { name: 'huisnummer', label: 'Huisnummer:', type: 'text' },
        { name: 'postcode', label: 'Postcode:', type: 'text' },
        { name: 'stad', label: 'Stad:', type: 'text' },
    ];

    const content = (
        <div className="py-8">
            <div className="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
                {/* Header volgens Wireframe-04 */}
                <div className="mb-6 border-b border-gray-200 pb-4 dark:border-zinc-800">
                    <h1 className="text-3xl font-bold tracking-tight text-gray-900 underline decoration-indigo-500 decoration-4 underline-offset-8 dark:text-zinc-100">
                        Wijzig Leveranciergegevens
                    </h1>
                </div>

                {/* Scenario 01: Succesmelding + 3 seconden redirect */}
                {successMessage && (
                    <div
                        className="mb-6 rounded-lg border border-emerald-300 bg-emerald-50 p-5 text-center shadow-sm dark:border-emerald-800 dark:bg-emerald-950/50"
                        id="wijziging-succes-melding"
                    >
                        <p className="text-base font-bold text-emerald-800 dark:text-emerald-200">
                            {successMessage}
                        </p>
                        <p className="mt-1 text-xs text-emerald-700 dark:text-emerald-300">
                            U wordt na {secondsLeft} seconde{secondsLeft === 1 ? '' : 'n'} automatisch doorgestuurd naar de pagina Leverancier Details...
                        </p>
                    </div>
                )}

                {/* Scenario 02: Foutmelding bij technische storing + 3 seconden redirect */}
                {errorMessage && (
                    <div
                        className="mb-6 rounded-lg border border-red-300 bg-red-50 p-5 text-center shadow-sm dark:border-red-800 dark:bg-red-950/50"
                        id="wijziging-fout-melding"
                    >
                        <p className="text-base font-bold text-red-800 dark:text-red-200">
                            {errorMessage}
                        </p>
                        <p className="mt-1 text-xs text-red-700 dark:text-red-300">
                            U wordt na {secondsLeft} seconde{secondsLeft === 1 ? '' : 'n'} automatisch doorgestuurd naar de pagina Leverancier Details...
                        </p>
                    </div>
                )}

                {/* Formulier volgens Wireframe-04 */}
                <form
                    onSubmit={handleSubmit}
                    className="rounded-lg border border-gray-300 bg-white p-6 shadow dark:border-zinc-700 dark:bg-zinc-900"
                >
                    <div className="space-y-4">
                        {fields.map((field) => (
                            <div
                                key={field.name}
                                className="grid grid-cols-1 items-center gap-2 sm:grid-cols-12"
                            >
                                <label
                                    htmlFor={field.name}
                                    className="text-sm font-semibold text-gray-800 sm:col-span-4 dark:text-zinc-200"
                                >
                                    {field.label}
                                </label>
                                <div className="sm:col-span-8">
                                    <input
                                        id={field.name}
                                        name={field.name}
                                        type={field.type}
                                        required
                                        value={data[field.name]}
                                        onChange={(e) => setData(field.name, e.target.value)}
                                        className="block w-full rounded-md border border-gray-300 px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100"
                                    />
                                    {errors[field.name] && (
                                        <p className="mt-1 text-xs text-red-600 dark:text-red-400">
                                            {errors[field.name]}
                                        </p>
                                    )}
                                </div>
                            </div>
                        ))}
                    </div>

                    {/* Knoppen Sla Op (links) en terug | home (rechts) volgens Wireframe-04 */}
                    <div className="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-gray-200 pt-5 dark:border-zinc-800">
                        <button
                            type="submit"
                            id="btn-sla-op"
                            disabled={processing}
                            className="inline-flex items-center rounded-md border border-gray-800 bg-indigo-600 px-6 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50"
                        >
                            Sla Op
                        </button>

                        <div className="flex items-center gap-3">
                            <Link
                                href={`/wijzigen-leveranciers/${leverancier.id}`}
                                id="btn-terug"
                                className="inline-flex items-center rounded-md border border-gray-300 bg-white px-5 py-2 text-sm font-semibold text-gray-800 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100 dark:hover:bg-zinc-700"
                            >
                                terug
                            </Link>
                            <Link
                                href="/dashboard"
                                id="btn-home"
                                className="inline-flex items-center rounded-md border border-gray-300 bg-white px-5 py-2 text-sm font-semibold text-gray-800 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100 dark:hover:bg-zinc-700"
                            >
                                home
                            </Link>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    );

    return (
        <>
            <Head title="Wijzig Leveranciergegevens" />
            <AuthenticatedLayout
                header={
                    <h2 className="text-xl font-semibold leading-tight text-gray-800 dark:text-zinc-100">
                        Wijzig Leveranciergegevens
                    </h2>
                }
            >
                {content}
            </AuthenticatedLayout>
        </>
    );
}
