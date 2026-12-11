import React from 'react';
import DashboardLayout from '@/Layouts/DashboardLayout';
import Breadcrumb from '@/Components/Breadcrumb/Breadcrumb';
import FaqForm from './Partials/FaqForm';

function FaqEdit({ faq, faqCategories }) {
  const detail = faq?.data ?? faq;

  return (
    <>
      <Breadcrumb title="Edit FAQ" pageName="Edit" prevPage={[{ text: 'FAQs', link: route('cms.faqs.index') }]} />

      <div className="content-box max-w-3xl">
        <FaqForm mode="edit" faq={detail} categories={faqCategories} />
      </div>
    </>
  );
}

FaqEdit.layout = (page) => <DashboardLayout title="Edit FAQ" children={page} />;

export default FaqEdit;

